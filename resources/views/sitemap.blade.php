<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>{{ url('/') }}</loc></url>@foreach($stories as $s)<url><loc>{{ route('story',$s->slug) }}</loc></url>@endforeach</urlset>
