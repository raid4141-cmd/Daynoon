@foreach (config('pwa.splash_screens', []) as $splash)
    <link rel="apple-touch-startup-image" href="{{ asset('splash/'.$splash['file']) }}" media="{{ $splash['media'] }}">
@endforeach
