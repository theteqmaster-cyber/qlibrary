# Q-Library 📚

> A read-only library extension of **Notak** — browse, search and read your Study Vault files (`.md` notes & `.pdf` documents) from a clean, beautiful web interface.

## Features
- 📁 **Folder tree** — mirrors your `~/StudyVault` structure with live file counts
- 🔍 **Full-text search** — search across all 180+ documents instantly
- 📖 **Markdown reader** — renders `.md` notes with syntax highlighting
- 📄 **PDF viewer** — streams PDFs inline, no download needed
- 🎯 **Focus Mode** — multi-panel study workspace (1–4 panels, each independent)
- 📚 **Collapsible sidebar** — click the logo to toggle icon-only mode
- 🌐 **Responsive** — works on desktop and mobile

## Stack
- **Backend**: PHP 8.x (built-in server, no framework, no composer)
- **Frontend**: Vanilla HTML + CSS + JavaScript (no npm, no build step)
- **Storage**: Reads directly from `~/StudyVault` (Notak's study vault)

## Run
```bash
./start.sh
```
Opens at **http://localhost:9000**

The script auto-kills any previous instance and relaunches. An autostart entry is also registered at `~/.config/autostart/qlibrary.desktop`.

## Structure
```
qlibrary/
├── index.html          # SPA shell
├── router.php          # PHP built-in server router
├── start.sh            # Launch script (port 9000)
├── api/
│   ├── config.php      # Vault path + shared helpers
│   ├── folders.php     # Folder tree API
│   ├── files.php       # Paginated file listing
│   ├── read.php        # MD→HTML renderer + PDF stream
│   ├── search.php      # Filename search
│   └── stats.php       # Dashboard counts
└── assets/
    ├── css/style.css       # Dark glassmorphic theme
    ├── css/animations.css  # Micro-animation utilities
    └── js/app.js           # All frontend logic
```

## Focus Mode
Click **🎯 Focus** in the header to enter study mode.  
- Up to **4 independent panels** arranged in a 2×2 grid
- Each panel has its own **search**, **file browser**, and **inline reader**
- Close panels with ✕ · Add panels with ＋ · Switch layouts with the preset buttons
