<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Quote Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #d23c5fff;
            color: #000;
        }
        nav {
            background-color: #FFD1DC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav a { margin: 0 1rem; color: #000; text-decoration:none; font-weight:500; }
        nav a:hover { color: #ADD8E6; }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            display: flex;
            gap: 2rem;
            padding: 0 1rem;
        }
        .column { flex: 1; }

        .generator-card {
            background:#fff;
            padding:2rem;
            border-radius:12px;
            box-shadow:0 6px 18px rgba(0,0,0,.08);
            margin-bottom:1.5rem;
        }
        .generator-card label { display:block; margin:0.5rem 0 0.25rem; font-weight:500; }
        .generator-card select,
        .generator-card input[type="text"],
        .generator-card input[type="number"],
        .generator-card button {
            width:100%;
            padding:0.6rem;
            margin-bottom:1rem;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:1rem;
        }
        .generator-card button {
            background:#ADD8E6;
            color:#000;
            font-weight:700;
            cursor:pointer;
            border:0;
        }
        .generator-card button:disabled { opacity:.6; cursor:not-allowed; }

        .message { padding:0.6rem 0.8rem; border-radius:6px; margin-bottom:1rem; display:none; }
        .message.error { background:#ffe6e6; color:#900; border:1px solid #f8caca; }
        .message.success { background:#e6fffa; color:#046; border:1px solid #bfeede; }

        .quote-preview {
            position: relative;
            width: 400px;  /* Square */
            height: 400px;
            margin: 0 auto 1rem;
            border: 1px solid #ccc;
            border-radius:12px;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            padding: 1rem;
            font-weight: 600;
        }

        .quote-text { 
            word-wrap: break-word;
        }

        .spinner { display:inline-block; width:18px; height:18px; border:3px solid rgba(0,0,0,0.15); border-top-color:#000; border-radius:50%; animation:spin .8s linear infinite; vertical-align:middle; margin-left:8px; }
        @keyframes spin { to { transform: rotate(360deg); } }

    </style>
</head>
<body>

<nav>
    <div><a href="{{ route('home') }}">Home</a></div>
    <div>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>
</nav>

<div class="container">

    <!-- Left Column -->
    <div class="column">
        <div class="generator-card">
            <h2>Generate Your Quote</h2>

            <div class="message error" id="error-msg"></div>
            <div class="message success" id="success-msg"></div>

            <label for="quote-theme">Quote Theme</label>
            <select id="quote-theme">
                <option value="love">Love</option>
                <option value="health">Health</option>
                <option value="funny">Funny</option>
                <option value="motivation">Motivation</option>
                <option value="friendship">Friendship</option>
                <option value="selfcare">Self-Care</option>
                <option value="calm">Calm</option>
            </select>

            <label for="font-size">Font Size</label>
            <input type="number" id="font-size" value="32" min="16" max="72">

            <label for="custom-text">Custom Quote (optional)</label>
            <input type="text" id="custom-text" placeholder="Enter your own quote">

            <div style="display:flex; gap:10px; align-items:center;">
                <button id="generate-btn">Generate Quote</button>
                <div id="spinner-holder" style="display:none;"><span class="spinner"></span><span class="small">Generating…</span></div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="column">
        <div class="generator-card">
            <h2>Preview & History</h2>

            <div class="quote-preview" id="quote-preview">
                <div class="quote-text" id="quote-preview-text">Your quote will appear here</div>
            </div>

            <div style="display:flex; gap:10px;">
                <button id="regenerate-btn">Regenerate</button>
                <a id="download-btn" href="#" download="quote.png">
                    <button>Download</button>
                </a>
            </div>

            <h3>History (last 3)</h3>
            <div class="generated-quotes" id="quote-history">
                @forelse($history ?? [] as $item)
                    <p>{{ $item->quote_text }}</p>
                @empty
                    <p style="color:#555; font-style:italic;">No quotes yet.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

<script>
(function(){
    const generateBtn = document.getElementById('generate-btn');
    const regenerateBtn = document.getElementById('regenerate-btn');
    const downloadBtn = document.getElementById('download-btn');
    const spinnerHolder = document.getElementById('spinner-holder');
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    const preview = document.getElementById('quote-preview');
    const previewText = document.getElementById('quote-preview-text');
    const fontSizeInput = document.getElementById('font-size');
    const quoteTheme = document.getElementById('quote-theme');
    const customText = document.getElementById('custom-text');
    const historyDiv = document.getElementById('quote-history');

    const fonts = [
        '/fonts/Poppins-Bold.ttf',
        '/fonts/Poppins-Medium.ttf',
        '/fonts/Poppins-Light.ttf'
    ];

    function showError(text){
        errorMsg.style.display = 'block';
        errorMsg.textContent = text;
        setTimeout(()=> errorMsg.style.display = 'none', 8000);
    }
    function showSuccess(text){
        successMsg.style.display = 'block';
        successMsg.textContent = text;
        setTimeout(()=> successMsg.style.display = 'none', 5000);
    }

    function lockUI(){ generateBtn.disabled=true; spinnerHolder.style.display='inline-flex'; }
    function unlockUI(){ generateBtn.disabled=false; spinnerHolder.style.display='none'; }

    async function generateQuote(){
        const theme = quoteTheme.value;
        const fontSize = parseInt(fontSizeInput.value) || 32;
        const text = customText.value.trim();

        if(!theme){ showError('Select a theme'); return; }

        lockUI();

        try {
            const res = await fetch("{{ route('generate') }}", {
                method:'POST',
                headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}' },
                body: JSON.stringify({ quote_theme: theme, custom_text: text })
            });

            const data = await res.json();

            if(!res.ok || !data.success){ showError(data.error || 'Failed'); unlockUI(); return; }

            const quoteText = data.quote_text;
            previewText.textContent = quoteText;
            previewText.style.fontSize = fontSize+'px';
            preview.style.backgroundImage = `url(${data.background_url})`;

            // Update history
            const p = document.createElement('p');
            p.textContent = quoteText;
            historyDiv.prepend(p);
            if(historyDiv.children.length>3) historyDiv.removeChild(historyDiv.lastChild);

            showSuccess('Quote generated!');
        } catch(e){
            console.error(e);
            showError('Network error');
        } finally { unlockUI(); }
    }

    generateBtn.addEventListener('click', generateQuote);
    regenerateBtn.addEventListener('click', generateQuote);

    // Download
    downloadBtn.addEventListener('click', async function(e){
        e.preventDefault();
        const canvas = document.createElement('canvas');
        canvas.width = 400; canvas.height = 400;
        const ctx = canvas.getContext('2d');

        // Draw background
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.src = preview.style.backgroundImage.replace(/url\(["']?/, '').replace(/["']?\)/, '');
        img.onload = ()=>{
            ctx.drawImage(img,0,0,400,400);
            ctx.font = fontSizeInput.value+'px Poppins';
            ctx.fillStyle = '#fff';
            ctx.textAlign='center';
            ctx.textBaseline='middle';

            const lines = previewText.textContent.match(/.{1,20}/g); // simple wrap
            lines.forEach((line,i)=>{
                ctx.fillText(line, 200, 200 + i*30 - ((lines.length-1)*15));
            });

            const url = canvas.toDataURL('image/png');
            downloadBtn.href = url;
            downloadBtn.click();
        };
    });

})();
</script>

</body>
</html>
