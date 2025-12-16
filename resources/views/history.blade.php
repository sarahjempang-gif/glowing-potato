<h2>Last 3 Generated Quotes</h2>

@foreach($quotes as $quote)
    <img src="{{ asset('storage/' . $quote->image_path) }}" width="200">
@endforeach
