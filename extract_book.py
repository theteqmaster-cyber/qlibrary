#!/usr/bin/env python3
"""
extract_book.py — Extracts clean chapters / pages from EPUB and PDF files
for QLibrary's minimalist Night Book & TTS Audiobook reader.
"""

import argparse
import html
import json
import os
import posixpath
import re
import subprocess
import unicodedata
import xml.etree.ElementTree as ET
import zipfile
from html.parser import HTMLParser
from pathlib import Path
from typing import Any, Dict, List, Optional, Tuple


class _BookHTMLParser(HTMLParser):
    """Converts XHTML chapter markup into clean structured blocks (headings & paragraphs)."""

    def __init__(self) -> None:
        super().__init__()
        self._skip = 0
        self._current_tag: Optional[str] = None
        self._buf: List[str] = []
        self.blocks: List[Dict[str, str]] = []

    def handle_starttag(self, tag: str, attrs: List[Tuple[str, Optional[str]]]) -> None:
        t = tag.lower()
        if t in {"script", "style", "head", "svg", "noscript"}:
            self._skip += 1
            return
        if self._skip > 0:
            return
        if t in {"h1", "h2", "h3", "h4", "p", "li", "blockquote"}:
            self._flush()
            self._current_tag = t
        elif t == "br":
            self._buf.append("\n")

    def handle_endtag(self, tag: str) -> None:
        t = tag.lower()
        if t in {"script", "style", "head", "svg", "noscript"}:
            if self._skip > 0:
                self._skip -= 1
            return
        if self._skip > 0:
            return
        if t in {"h1", "h2", "h3", "h4", "p", "li", "blockquote", "div", "section"}:
            self._flush()

    def handle_data(self, data: str) -> None:
        if self._skip == 0 and data:
            self._buf.append(data)

    def _flush(self) -> None:
        raw = html.unescape("".join(self._buf))
        raw = unicodedata.normalize("NFKC", raw)
        raw = re.sub(r"\s+", " ", raw).strip()
        self._buf = []
        tag = self._current_tag or "p"
        self._current_tag = None
        if not raw or len(raw) < 2:
            return
        if tag in {"h1", "h2", "h3", "h4"}:
            self.blocks.append({"kind": tag, "text": raw})
        elif tag == "blockquote":
            self.blocks.append({"kind": "quote", "text": raw})
        elif tag == "li":
            self.blocks.append({"kind": "li", "text": raw})
        else:
            self.blocks.append({"kind": "p", "text": raw})


def clean_prose(text: str) -> str:
    text = unicodedata.normalize("NFKC", text)
    text = re.sub(r"[\x00-\x08\x0b\x0e-\x1f\x7f-\x9f]", " ", text)
    text = text.replace("\r\n", "\n").replace("\r", "\n")
    return text.strip()


def extract_epub(path: str) -> Dict[str, Any]:
    chapters: List[Dict[str, Any]] = []
    book_title = Path(path).stem
    author = ""

    with zipfile.ZipFile(path, "r") as zf:
        names = set(zf.namelist())
        opf_path = ""
        if "META-INF/container.xml" in names:
            try:
                croot = ET.fromstring(zf.read("META-INF/container.xml"))
                for elem in croot.iter():
                    if elem.tag.endswith("rootfile") and elem.attrib.get("full-path"):
                        opf_path = elem.attrib["full-path"]
                        break
            except Exception:
                pass
        if not opf_path:
            opfs = sorted(n for n in names if n.lower().endswith(".opf"))
            if opfs:
                opf_path = opfs[0]

        spine_hrefs: List[str] = []
        if opf_path and opf_path in names:
            try:
                oroot = ET.fromstring(zf.read(opf_path))
                base_dir = posixpath.dirname(opf_path)
                manifest: Dict[str, Tuple[str, str]] = {}
                for el in oroot.iter():
                    tag = el.tag.split("}")[-1].lower()
                    if tag == "title" and el.text and el.text.strip():
                        book_title = el.text.strip()
                    elif tag == "creator" and el.text and el.text.strip():
                        author = el.text.strip()
                    elif tag == "item":
                        iid = el.attrib.get("id", "")
                        href = el.attrib.get("href", "")
                        mtype = el.attrib.get("media-type", "")
                        if iid and href:
                            full = posixpath.normpath(posixpath.join(base_dir, href)) if base_dir else href
                            manifest[iid] = (full, mtype)
                    elif tag == "itemref":
                        idref = el.attrib.get("idref", "")
                        if idref in manifest:
                            full, mtype = manifest[idref]
                            if "html" in mtype or full.lower().endswith((".xhtml", ".html", ".htm")):
                                spine_hrefs.append(full)
            except Exception:
                spine_hrefs = []

        if not spine_hrefs:
            spine_hrefs = sorted(
                n for n in names
                if n.lower().endswith((".xhtml", ".html", ".htm"))
                and "toc" not in posixpath.basename(n).lower()
                and "nav" not in posixpath.basename(n).lower()
            )

        total_words = 0
        for idx, href in enumerate(spine_hrefs):
            if href not in names:
                continue
            raw_html = zf.read(href).decode("utf-8", errors="ignore")
            parser = _BookHTMLParser()
            parser.feed(raw_html)
            parser.close()
            if not parser.blocks:
                continue

            ch_title = ""
            for b in parser.blocks:
                if b["kind"] in {"h1", "h2", "h3"} and len(b["text"]) <= 110:
                    ch_title = b["text"]
                    break
            if not ch_title:
                stem = Path(href).stem.replace("-", " ").replace("_", " ").strip()
                ch_title = stem.title() if stem else f"Section {idx + 1}"

            # Skip near-empty copyright/cover stubs unless substantial
            wc = sum(len(b["text"].split()) for b in parser.blocks)
            if wc < 15:
                continue

            total_words += wc
            md_lines: List[str] = []
            for b in parser.blocks:
                k, t = b["kind"], b["text"]
                if k == "h1":
                    md_lines.append(f"# {t}")
                elif k == "h2":
                    md_lines.append(f"## {t}")
                elif k in {"h3", "h4"}:
                    md_lines.append(f"### {t}")
                elif k == "quote":
                    md_lines.append(f"> {t}")
                elif k == "li":
                    md_lines.append(f"- {t}")
                else:
                    md_lines.append(t)

            chapters.append({
                "title": ch_title,
                "word_count": wc,
                "markdown": "\n\n".join(md_lines),
            })

    if not chapters:
        return {"ok": False, "error": "No readable chapters found inside EPUB archive."}

    merged_md = "\n\n".join(ch["markdown"] for ch in chapters)
    return {
        "ok": True,
        "title": book_title,
        "author": author,
        "chapters": chapters,
        "word_count": total_words,
        "markdown": merged_md,
    }


def extract_pdf(path: str) -> Dict[str, Any]:
    try:
        res = subprocess.run(
            ["/usr/bin/pdftotext", "-enc", "UTF-8", path, "-"],
            capture_output=True,
            text=True,
            errors="ignore",
            timeout=30,
        )
        raw = res.stdout or ""
    except Exception as exc:
        return {"ok": False, "error": f"PDF text extraction error: {exc}"}

    raw = clean_prose(raw)
    if len(raw) < 30:
        return {"ok": False, "error": "This PDF appears to be scanned images with no extractable text layer."}

    # Split by form feed into natural pages, skipping blank pages and cleaning hyphenation/line wraps
    raw_pages = [p.strip() for p in raw.split("\x0c") if p.strip()]
    pages_md: List[str] = []
    total_words = 0

    for p_idx, page_txt in enumerate(raw_pages, 1):
        # Convert PDF private-use/symbol bullets into clean Markdown list lines
        norm_page = re.sub(r"[\uf0b7\uf0a7\uf0d8\u2022\u25aa]\s*", "\n- ", page_txt)
        lines = [re.sub(r"[ \t]+", " ", l).strip() for l in norm_page.split("\n")]
        paras: List[str] = []
        buf = ""
        for l in lines:
            if not l:
                if buf:
                    paras.append(buf)
                    buf = ""
                continue
            if l.startswith("- "):
                if buf:
                    paras.append(buf)
                    buf = ""
                buf = l
                continue
            if re.fullmatch(r"\d{1,4}", l):
                continue
            if buf.endswith("-") and len(buf) > 3:
                buf = buf[:-1] + l
            else:
                buf = f"{buf} {l}".strip() if buf else l
        if buf:
            paras.append(buf)
        if not paras:
            continue
        wc = sum(len(p.split()) for p in paras)
        total_words += wc
        heading = f"## Page {p_idx}"
        pages_md.append(heading + "\n\n" + "\n\n".join(paras))

    return {
        "ok": True,
        "page_count": len(pages_md),
        "word_count": total_words,
        "markdown": "\n\n".join(pages_md),
    }


def main() -> None:
    parser = argparse.ArgumentParser(description="Extract EPUB or PDF text into readable QLibrary JSON")
    parser.add_argument("--type", required=True, choices=["epub", "pdf"])
    parser.add_argument("--path", required=True)
    args = parser.parse_args()

    if not os.path.isfile(args.path):
        print(json.dumps({"ok": False, "error": "File not found"}))
        return

    if args.type == "epub":
        print(json.dumps(extract_epub(args.path), ensure_ascii=False))
    else:
        print(json.dumps(extract_pdf(args.path), ensure_ascii=False))


if __name__ == "__main__":
    main()
