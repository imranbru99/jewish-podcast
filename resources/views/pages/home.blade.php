@extends('layouts.app')

@section('title', 'Kehillacast')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Kehillacast</h1>
        <p>Kehillacast queues a shiur, the teacher, the text on the table, and the minute where you paused the recording.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Shiurim</a></div>
        <ul><li><strong>Shiur</strong> — recorded on each shiurim row.</li><li><strong>Teacher</strong> — recorded on each shiurim row.</li><li><strong>Text</strong> — recorded on each shiurim row.</li><li><strong>Heard</strong> — recorded on each shiurim row.</li><li><strong>Minute</strong> — recorded on each shiurim row.</li><li><strong>Finished</strong> — recorded on each shiurim row.</li><li><strong>Takeaway</strong> — recorded on each shiurim row.</li></ul>
    </div>
</section>
@endsection
