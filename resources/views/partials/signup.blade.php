<section class="signup" id="follow"><h2>செய்தி மடல்</h2><p>Left Lane செய்திகளை மின்னஞ்சலில் பெறப் பதிவு செய்யுங்கள்.</p>
@if(session('signup'))<p role="status">{{ session('signup') }}</p>@else
<form method="post" action="/subscribe">@csrf<label>மின்னஞ்சல்<input required type="email" autocomplete="email" name="email" placeholder="you@example.com"></label>
<label class="check"><input required type="checkbox" name="consent" value="1"> செய்தி மடலைப் பெற சம்மதிக்கிறேன்.</label>
<button class="action">பதிவு செய் →</button></form>@endif
@error('email')<p role="alert">{{ $message }}</p>@enderror @error('consent')<p role="alert">{{ $message }}</p>@enderror</section>
