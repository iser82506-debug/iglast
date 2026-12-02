<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#09090b">
  <meta name="description" content="Download Instagram Reels and public videos with InstaDrop by Taher.">
  <title>InstaDrop — Instagram Downloader by Taher</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{color-scheme:dark;--bg:#09090b;--panel:#111114;--line:rgba(255,255,255,.09);--muted:#92929d;--pink:#ff4d8d;--orange:#ff9a52;--white:#f8f8fb}
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--bg);color:var(--white);font-family:"DM Sans",sans-serif;min-height:100vh;overflow-x:hidden}
    body:before{content:"";position:fixed;inset:-30%;z-index:-2;background:radial-gradient(ellipse at 50% 20%,rgba(255,77,141,.14),transparent 34%),radial-gradient(ellipse at 80% 60%,rgba(255,154,82,.09),transparent 30%);pointer-events:none}
    .noise{position:fixed;inset:0;z-index:-1;pointer-events:none;opacity:.12;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.18'/%3E%3C/svg%3E")}
    .wrap{width:min(1120px,calc(100% - 40px));margin:auto}.nav{height:82px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,.055)}
    .brand{display:flex;align-items:center;gap:11px;text-decoration:none;color:var(--white);font-family:"Space Grotesk";font-weight:700;letter-spacing:-.6px;font-size:20px}
    .logo{width:36px;height:36px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(140deg,#ffb45f,#ff4d8d 65%,#a855f7);box-shadow:0 5px 25px #ff4d8d33}
    .logo svg{width:21px;height:21px}.by{font-size:12px;color:#aaaab3;border:1px solid var(--line);padding:7px 11px;border-radius:99px}
    main{padding:82px 0 70px}.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border:1px solid #ff6b9b3b;border-radius:99px;color:#ff9ab9;background:#ff4d8d0d;font-size:12px;font-weight:700;letter-spacing:.8px;text-transform:uppercase}
    .dot{width:7px;height:7px;border-radius:50%;background:#ff6b9b;box-shadow:0 0 12px #ff6b9b}
    h1{font-family:"Space Grotesk";font-size:clamp(43px,7vw,76px);line-height:1.02;letter-spacing:-4px;margin:23px 0 17px;font-weight:700}
    h1 span{background:linear-gradient(100deg,#ffb45f 0%,#ff5b9b 50%,#c084fc 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
    .sub{max-width:570px;margin:0 auto;color:#a5a5af;font-size:16px;line-height:1.75}
    .hero{text-align:center}.download-card{width:min(720px,100%);margin:42px auto 0;padding:10px;border:1px solid rgba(255,255,255,.12);border-radius:22px;background:linear-gradient(145deg,rgba(255,255,255,.085),rgba(255,255,255,.025));box-shadow:0 25px 90px #0008, inset 0 1px 0 #ffffff14;backdrop-filter:blur(18px)}
    .input-row{display:flex;gap:9px;padding:5px}.urlbox{min-width:0;flex:1;display:flex;align-items:center;gap:12px;padding:0 15px}
    .urlbox svg{width:20px;flex:none;color:#a3a3ad}.urlbox input{width:100%;height:58px;border:0;outline:0;background:transparent;color:white;font:500 15px "DM Sans";min-width:0}.urlbox input::placeholder{color:#73737e}
    .paste{border:0;background:transparent;color:#c2c2cb;font:600 12px "DM Sans";padding:9px;cursor:pointer}.paste:hover{color:white}
    .go{border:0;border-radius:14px;padding:0 25px;min-height:56px;color:#171016;font:800 14px "DM Sans";background:linear-gradient(110deg,#ffb45f,#ff6b9b);cursor:pointer;box-shadow:0 7px 25px #ff5b9b2b;transition:.2s;white-space:nowrap}
    .go:hover{transform:translateY(-2px);box-shadow:0 10px 32px #ff5b9b55}.go:disabled{opacity:.65;cursor:wait;transform:none}
    .hint{font-size:12px;color:#777782;margin:12px 8px 7px;text-align:left}.status{display:none;margin:13px 8px 4px;padding:12px 14px;border-radius:12px;text-align:left;font-size:13px;line-height:1.5;background:#ffffff0a;color:#ddd}.status.show{display:block}.status.error{color:#ffb3c5;background:#ff4d8d12}
    .trust{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin:23px 0 0;color:#92929d;font-size:12px}.trust span{display:flex;align-items:center;gap:7px}.trust svg{width:15px;color:#ff8eb2}
    .features{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:86px auto 0;max-width:900px}.feature{padding:22px;border:1px solid var(--line);border-radius:18px;background:linear-gradient(145deg,#ffffff08,#ffffff03);text-align:left}.ficon{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:#ff6b9b15;color:#ff8eb2;margin-bottom:16px}.ficon svg{width:19px}.feature h3{font-size:14px;margin:0 0 7px}.feature p{font-size:12px;line-height:1.65;color:#92929d;margin:0}
    .how{max-width:760px;margin:82px auto 0;text-align:center}.how h2{font:700 28px "Space Grotesk";letter-spacing:-1px;margin:0 0 26px}.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.step{padding:19px 12px;border:1px solid var(--line);border-radius:16px;background:#ffffff05}.num{font:700 12px "Space Grotesk";color:#ff8eb2}.step b{display:block;font-size:13px;margin:8px 0 5px}.step small{color:#888894;font-size:11px;line-height:1.5}
    footer{border-top:1px solid #ffffff0d;padding:24px 0 30px;color:#777782;font-size:12px}.foot{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}.foot strong{color:#c8c8d0;font-weight:600}
    @media(max-width:650px){.wrap{width:min(100% - 28px,1120px)}main{padding:65px 0 55px}h1{letter-spacing:-2.5px}.download-card{padding:8px;border-radius:18px}.input-row{flex-wrap:wrap}.urlbox{width:100%;flex-basis:100%;padding:0 10px}.urlbox input{height:52px}.paste{margin-left:auto}.go{width:100%;min-height:52px}.features{grid-template-columns:1fr;margin-top:60px}.feature{display:flex;gap:14px;padding:17px}.ficon{flex:none;margin:0}.how{margin-top:62px}.steps{grid-template-columns:1fr}.step{display:flex;align-items:center;text-align:left;gap:13px}.num{font-size:14px}.step b{margin:0 0 3px}.step small{display:block}.by{font-size:11px}}
    @media(prefers-reduced-motion:no-preference){.hero>*{animation:rise .7s both}.hero>*:nth-child(2){animation-delay:.08s}.hero>*:nth-child(3){animation-delay:.16s}.hero>*:nth-child(4){animation-delay:.24s}@keyframes rise{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:none}}}
  </style>
</head>
<body><div class="noise"></div>
  <div class="wrap">
    <header class="nav">
      <a class="brand" href="#"><span class="logo"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6" r="1" fill="white" stroke="none"/></svg></span>InstaDrop</a>
      <span class="by">A tool by Taher</span>
    </header>
    <main>
      <section class="hero">
        <div class="eyebrow"><i class="dot"></i> Instagram video downloader</div>
        <h1>Your favourite moments.<br><span>Saved in seconds.</span></h1>
        <p class="sub">Download Instagram Reels and public videos in a few clicks. Just paste a link and let InstaDrop do the rest.</p>
        <form class="download-card" id="downloadForm" action="download.php" method="get" target="_blank">
          <div class="input-row">
            <div class="urlbox">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
              <input id="url" name="reel" type="url" placeholder="Paste Instagram Reel or video link here..." autocomplete="url" required>
              <button class="paste" type="button" id="pasteBtn">PASTE</button>
            </div>
            <button class="go" id="goBtn" type="submit">Download <span aria-hidden="true">↗</span></button>
          </div>
          <div class="hint">Supports public Instagram Reels, posts and video links.</div>
          <div class="status" id="status" role="status" aria-live="polite"></div>
        </form>
        <div class="trust">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>No login required</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/></svg>Simple & fast</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18m-7-7 7 7 7-7"/></svg>Direct download</span>
        </div>
      </section>
      <section class="features">
        <article class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><path d="m10 8 6 4-6 4z"/></svg></div><div><h3>Reels & videos</h3><p>Save supported public Instagram Reels and video posts to your device.</p></div></article>
        <article class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M5 17v3h14v-3"/></svg></div><div><h3>Easy downloading</h3><p>No complicated steps. Paste your link and start the download.</p></div></article>
        <article class="feature"><div class="ficon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg></div><div><h3>Privacy minded</h3><p>We don't ask for your Instagram password or account access.</p></div></article>
      </section>
      <section class="how">
        <h2>Three steps. That's it.</h2>
        <div class="steps">
          <div class="step"><span class="num">01</span><div><b>Copy the link</b><small>Copy a public Reel or video URL from Instagram.</small></div></div>
          <div class="step"><span class="num">02</span><div><b>Paste it here</b><small>Drop the link into the box above.</small></div></div>
          <div class="step"><span class="num">03</span><div><b>Download</b><small>Tap Download. Your file will open in a new tab.</small></div></div>
        </div>
      </section>
    </main>
    <footer><div class="foot"><span>© <span id="year"></span> <strong>InstaDrop</strong> · Made by Taher</span><span>Independent tool · Not affiliated with Instagram or Meta</span></div></footer>
  </div>
<script>
const form=document.getElementById('downloadForm'), input=document.getElementById('url'), statusBox=document.getElementById('status'), pasteBtn=document.getElementById('pasteBtn'), goBtn=document.getElementById('goBtn');
document.getElementById('year').textContent=new Date().getFullYear();
pasteBtn.addEventListener('click',async()=>{try{input.value=await navigator.clipboard.readText();input.focus();}catch{status('Clipboard access was blocked. Paste your link manually (Ctrl + V).',true)}});
function status(message,error=false){statusBox.textContent=message;statusBox.className='status show'+(error?' error':'');}
form.addEventListener('submit',e=>{
  const raw=input.value.trim();
  let parsed;try{parsed=new URL(raw)}catch{e.preventDefault();status('Please enter a valid Instagram link.',true);return}
  const host=parsed.hostname.toLowerCase().replace(/^www\./,'');
  if(!['instagram.com','m.instagram.com','ddinstagram.com','kkinstagram.com'].includes(host)){e.preventDefault();status('That does not look like a supported Instagram URL.',true);return}
  if(!/\/(reel|reels|p|tv|share)\//i.test(parsed.pathname)){e.preventDefault();status('Please use an Instagram Reel, post or video link.',true);return}
  status('Your download is being prepared in a new tab. This can take a little while.');
  goBtn.disabled=true;goBtn.innerHTML='Preparing…';
  setTimeout(()=>{goBtn.disabled=false;goBtn.innerHTML='Download <span aria-hidden="true">↗</span>';},4500);
});
</script>
</body>
</html>
