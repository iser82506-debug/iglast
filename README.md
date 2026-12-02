# InstaDrop by Taher

A dark, responsive Instagram Reel and public video downloader. A PHP frontend (`index.php`) sends the link to a PHP backend (`download.php`) that resolves and streams the media, deployed as a Docker Web Service on Render.

## Project structure

```
instadrop-by-taher/
├── index.php              Frontend UI with client-side URL validation
├── download.php           Backend: resolves the link and streams the file
├── Dockerfile             PHP 8.3 + Apache, listens on $PORT
├── docker-entrypoint.sh   Applies Render's PORT at container start
├── .dockerignore
├── .gitignore
└── README.md
```

## 1. Upload to GitHub

1. Unzip `instadrop-by-taher.zip`.
2. Create a new GitHub repository (for example `instadrop-by-taher`).
3. Upload the **contents** of the `instadrop-by-taher` folder to the repository root, so `Dockerfile` and `index.php` sit at the top level.
4. Commit to the `main` branch.

## 2. Create the Render Web Service

1. In the Render dashboard, choose **New → Web Service**.
2. Connect your GitHub account and select the `instadrop-by-taher` repository.
3. Configure:
   - **Name:** `instadrop-by-taher`
   - **Branch:** `main`
   - **Root Directory:** *(leave blank)*
   - **Runtime:** **Docker**
   - **Dockerfile Path:** `./Dockerfile`
   - **Instance Type:** Free to test. Free instances sleep after inactivity, so the first request can take 30–60 seconds. Choose a paid instance for reliable downloads.
4. Click **Create Web Service** and wait for the build to finish.

Render sets the `PORT` variable automatically. The container reads it and falls back to `10000` if it is absent.

## 3. Test the deployment

1. Open the Render URL shown on the service page.
2. Paste a **public** Instagram Reel link, for example `https://www.instagram.com/reel/XXXXXXXXXXX/`.
3. Press **Download**. The file opens in a new tab and downloads as an MP4.
4. Check the health of the service by loading the homepage. If you see the InstaDrop page, the Apache and PHP layers are working.

If a download fails, the backend returns a short plain-text message in the new tab (for example `unsupported instagram link` or `upstream rendering timed out`). The Render **Logs** tab shows PHP errors, which are written to the log and never shown to visitors.

## How it works

- `index.php` validates the link in the browser: it must be a valid URL on a supported Instagram host and contain a `/reel/`, `/reels/`, `/p/`, `/tv/` or `/share/` path.
- The form submits `reel` to `download.php` in a new tab.
- `download.php` canonicalises the link, only accepts Instagram hosts, asks the upstream resolver for media, and streams the result with HTTP Range support, so large files and resumed downloads work.

## Limitations

- **External dependency.** Media resolution depends on SnapSave's upstream endpoints. If SnapSave changes its page, token format, or rate limits, downloads will fail until the backend is updated. Nothing in this project can guarantee that a given link will download.
- **Public content only.** Private accounts, login-protected posts and age-restricted media are not supported. The app never asks for Instagram credentials.
- **Rendering delays.** Some links need an upstream rendering task. The backend polls for up to 180 seconds before giving up.
- **Plain-text errors.** `download.php` returns its messages as plain text in the new tab, as the supplied backend was written. The frontend shows its own validation messages inline.
- **Terms and rights.** Download only content you own or have permission to save. Instagram's Terms of Use restrict scraping and copying content, and this tool does not change that. Downloading other people's content may infringe their copyright.
- **Free-tier hosting.** Render free instances spin down when idle and have limited bandwidth, so very large files may be slow or fail on free plans.
- **Not affiliated.** InstaDrop is an independent tool and is not affiliated with Instagram or Meta.

Made by Taher.
