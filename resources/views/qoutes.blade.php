<div id="quote-container">
    <p id="quote-text"></p>
    <p id="quote-author"></p>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('/api/quotes')
        .then(res => res.json())
        .then(data => {
            // NVIDIA API might return the generated text inside a field like 'text'
            // Adjust this based on the actual JSON structure
            if(data && data.output && data.output.length > 0){
                let content = data.output[0].content; // example path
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
        })
        .catch(err => console.error('Error fetching quotes:', err));
});
</script>
