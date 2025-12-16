@extends('layouts.app')

@section('content')
<div class="quote-background" style="position: relative;">
    <!-- Local background image -->
    <img src="{{ asset('backgrounds/your-background.jpg') }}" alt="Background" style="width:100%; height:auto;">

    <!-- Quote container -->
    <div id="quote-container" style="position:absolute; top:30%; left:50%; transform:translateX(-50%); color:white; text-align:center;">
        <p id="quote-text" style="font-size:24px; font-weight:bold;"></p>
        <p id="quote-author" style="font-size:18px; margin-top:10px;"></p>
    </div>
</div>

<script>
async function fetchQuote() {
    try {
        const res = await fetch('/api/quotes');
        const data = await res.json();

        // Adjust based on NVIDIA API output structure
        if(data && data.output && data.output.length > 0){
            const content = data.output[0].content; 
            let quotes = [];
            try {
                quotes = JSON.parse(content);
            } catch(e) {
                console.error('Failed to parse quotes JSON', e);
            }

            if(quotes.length > 0){
                const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
                document.getElementById('quote-text').textContent = `"${randomQuote.text}"`;
                document.getElementById('quote-author').textContent = `— ${randomQuote.author}`;
            }
        }
    } catch(err) {
        console.error('Error fetching quotes:', err);
    }
}

// Fetch a quote immediately
fetchQuote();

// Refresh quote every 10 seconds
setInterval(fetchQuote, 10000);
</script>
@endsection
