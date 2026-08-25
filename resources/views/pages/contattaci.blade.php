@extends('layouts.app')

@section('content')
    <main>
        <section>
            <h1>Contatti</h1>
            <p class="top-margin-large">Per informazioni su iscrizioni, percorsi e aspetti organizzativi puoi contattare lo staff di Rovigo in Love.</p>
            <a href="mailto:info@rovigoinlove.it" class="btn top-margin-xl mobile-fullwidth">Scrivici</a>
        </section>

        <section class="grid-2">
            <div class="card">
                <h2>Email</h2>
                <p class="top-margin-large"><a class="hyperlink" href="mailto:info@rovigoinlove.it">info@rovigoinlove.it</a><br><a class="hyperlink" href="tel:+393801745105">+39 380 174 5105</a></p>
            </div>
            <div class="card">
                <h2>Luogo evento</h2>
                <p class="top-margin-large">Rovigo, Veneto · partenza e arrivo nel cuore della città.</p>
            </div>
        </section>
    </main>
@endsection
