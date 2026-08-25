@extends('layouts.app')

@push('head')
    <script type="application/ld+json">
    {"@@context":"https://schema.org","@@type":"SportsEvent","name":"Rovigo in Love","eventAttendanceMode":"https://schema.org/OfflineEventAttendanceMode","eventStatus":"https://schema.org/EventScheduled","url":"https://www.rovigoinlove.it/","image":"{{ url('/images/rovigo/hero-2026.png') }}","description":"L’evento podistico che unisce sport, divertimento e passione nel cuore di Rovigo.","location":{"@@type":"Place","name":"Rovigo","address":{"@@type":"PostalAddress","addressLocality":"Rovigo","addressRegion":"Veneto","addressCountry":"IT"}},"organizer":{"@@type":"Organization","name":"RUN IT A.S.D."}}
    </script>
@endpush

@section('content')
    <header class="ril-hero">
        <div class="ril-hero__media" role="img" aria-label="Runner alla partenza di Rovigo in Love"></div><div class="ril-hero__wash"></div>
        <div class="ril-hero__content">
            <p class="ril-kicker"><span></span> Rovigo · il weekend più romantico dell’anno</p>
            <h1>Corri con il <br><em>cuore.</em></h1>
            <p class="ril-hero__lead">Sport, sorrisi e migliaia di persone nel centro di Rovigo. Scegli la tua sfida e vivi la città da una prospettiva completamente nuova.</p>
            <div class="ril-actions"><a href="#percorsi" class="ril-btn ril-btn--coral">Scopri i percorsi <span>↘</span></a><a href="/iscrizione" class="ril-btn ril-btn--glass">Iscriviti ora <span>→</span></a></div>
        </div>
        <div class="ril-hero__stamp" aria-hidden="true"><strong>21</strong><span>KM DI<br>EMOZIONI</span></div>
    </header>

    <div class="ril-marquee" aria-label="Le esperienze di Rovigo in Love"><div>HALF MARATHON <b>♥</b> RELAY IN LOVE <b>♥</b> CITY RUN <b>♥</b> WALK FOR YOUR SCHOOL <b>♥</b> ROVIGO IN DOG <b>♥</b></div></div>

    <main class="ril-main">
        <section id="manifesto" class="ril-intro">
            <div class="ril-intro__label"><span>01</span> UNA CITTÀ<br>CHE CORRE</div>
            <div class="ril-intro__copy"><p>Rovigo in Love non è solo una gara.</p><h2>È la città che si mette in movimento, <em>insieme.</em></h2><div class="ril-intro__columns"><p>Dalla mezza maratona omologata FIDAL alle proposte aperte a tutti: un evento in cui performance, divertimento e comunità condividono lo stesso traguardo.</p><p>Runner, famiglie, scuole e amici riempiono il centro di energia. Perché il risultato più bello è vivere Rovigo con chi ami.</p></div></div>
        </section>

        <section id="percorsi" class="ril-races">
            <div class="ril-section-head"><div><span>02 · TROVA LA TUA SFIDA</span><h2>Tre modi di<br><em>vivere la corsa.</em></h2></div><p>Dalla prestazione al puro divertimento: c’è una partenza per ogni passo.</p></div>
            <div class="ril-race-list">
                <article class="ril-race ril-race--half"><div class="ril-race__number">01</div><div class="ril-race__photo"><img src="/images/rovigo/half-marathon.jpg" alt="Atleti della Brooks Half Marathon" loading="lazy"></div><div class="ril-race__body"><span>COMPETITIVA · FIDAL</span><h3>Brooks<br>Half Marathon</h3><p>21,097 km nel cuore di Rovigo per chi corre contro il tempo, senza dimenticare il paesaggio.</p><a href="/iscrizione?percorso=Brooks%20Half%20Marathon%2021K">SCEGLI LA 21K ↗</a></div><strong class="ril-race__distance">21K</strong></article>
                <article class="ril-race ril-race--relay"><div class="ril-race__number">02</div><div class="ril-race__photo"><img src="/images/rovigo/relay.png" alt="Due atlete si passano il testimone alla Relay in Love" loading="lazy"></div><div class="ril-race__body"><span>IN DUE · LUDICO MOTORIA</span><h3>Relay<br>in Love</h3><p>La mezza maratona da dividere con una persona speciale. Due frazioni, un unico traguardo.</p><a href="/iscrizione?percorso=Relay%20in%20Love">CORRI IN COPPIA ↗</a></div><strong class="ril-race__distance">2×</strong></article>
                <article class="ril-race ril-race--city"><div class="ril-race__number">03</div><div class="ril-race__photo"><img src="/images/rovigo/city-run.png" alt="Partenza della City Run" loading="lazy"></div><div class="ril-race__body"><span>APERTA A TUTTI</span><h3>City<br>Run</h3><p>Cinque o dieci chilometri senza cronometro: la festa più colorata per famiglie, scuole e gruppi.</p><a href="/iscrizione?percorso=City%20Run%205%2F10K">ENTRA NELLA FESTA ↗</a></div><strong class="ril-race__distance">5/10</strong></article>
            </div>
        </section>

        <section class="ril-community">
            <div class="ril-community__image"><img src="/images/rovigo/hero-2026.png" alt="La comunità di Rovigo in Love" loading="lazy"><span>OLTRE 5.000<br>VOLTE GRAZIE</span></div>
            <div class="ril-community__copy"><span>03 · MOLTO PIÙ DI UNA GARA</span><h2>Ogni passo<br><em>lascia il segno.</em></h2><p>Rovigo in Love fa bene alla città. Il Charity Program, Walk for your School e Rovigo in Dog trasformano la partecipazione in un gesto concreto e condiviso.</p><div class="ril-community__links"><a href="/partnership">CHARITY PROGRAM <b>↗</b></a><a href="/iscrizione">WALK FOR YOUR SCHOOL <b>↗</b></a><a href="/iscrizione">ROVIGO IN DOG <b>↗</b></a></div></div>
        </section>

        <section class="ril-steps">
            <div class="ril-section-head ril-section-head--light"><div><span>04 · PRONTI, PARTENZA</span><h2>La tua gara<br><em>inizia qui.</em></h2></div><a href="/iscrizione" class="ril-btn ril-btn--light">Iscriviti ora <span>→</span></a></div>
            <div class="ril-steps__grid"><article><b>1</b><h3>Scegli l’esperienza</h3><p>Trova il percorso che parla di te.</p></article><article><b>2</b><h3>Iscriviti online</h3><p>Inserisci i dati e completa il pagamento.</p></article><article><b>3</b><h3>Ricevi la conferma</h3><p>Il tuo titolo di partecipazione arriva via email.</p></article><article><b>4</b><h3>Vivi Rovigo</h3><p>Ci vediamo sotto l’arco di partenza.</p></article></div>
        </section>

        <section id="sponsor" class="ril-partner"><span>PARTNER TECNICO</span><img src="/images/rovigo/brooks.png" alt="Brooks"><p>Una manifestazione resa possibile da partner, istituzioni, associazioni e centinaia di volontari.</p><a href="/partnership">SCOPRI TUTTI I PARTNER →</a></section>
    </main>
@endsection
