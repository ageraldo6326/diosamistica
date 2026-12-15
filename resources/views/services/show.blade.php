<!DOCTYPE html>
<html lang="es" class="scroll-smooth motion-reduce:scroll-auto">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $readingService['name'] }} con Diosa Mística por US${{ number_format($readingService['price_cents'] / 100, 0) }}. {{ $readingService['hook'] }}">
        <meta name="theme-color" content="#0D1024">

        <title>{{ $readingService['name'] }} · Diosa Mística</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700|dm-sans:400,500,600,700|unifrakturcook:700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="landing-page min-h-dvh overflow-x-hidden bg-mystic-ink text-mystic-ivory antialiased" data-public-page>
        <a href="#contenido" class="skip-link">Saltar al contenido</a>

        <header class="site-header">
            <div class="mystic-container flex min-h-18 items-center justify-between gap-3 py-3">
                <a href="{{ route('home') }}" class="brand group" aria-label="Diosa Mística, volver al inicio">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 44 44" class="size-full" fill="none">
                            <path d="M4.5 22s6.4-10 17.5-10 17.5 10 17.5 10-6.4 10-17.5 10S4.5 22 4.5 22Z" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="22" cy="22" r="5.2" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="22" cy="22" r="2" fill="currentColor" />
                            <path d="M22 7.5v2.3M22 34.2v2.3M7.5 22H5.2M38.8 22h-2.3" stroke="currentColor" stroke-linecap="round" stroke-width="1.2" />
                        </svg>
                    </span>
                    <span class="grid leading-none">
                        <span class="font-mystic text-[1.05rem] font-semibold tracking-[0.22em] text-mystic-ivory">DIOSA MÍSTICA</span>
                        <span class="mt-1 text-[0.56rem] font-semibold uppercase tracking-[0.3em] text-mystic-gold/80">Oráculo simbólico</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-1 lg:flex" aria-label="Navegación principal">
                    <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                    <a href="{{ route('home') }}#servicios" class="nav-link">Lecturas y precios</a>
                    <a href="{{ route('home') }}#tirada" class="nav-link">Tirada de muestra</a>
                    <a href="{{ route('home') }}#conocela" class="nav-link">Diosa Mística</a>
                    <a href="{{ route('home') }}#preguntas" class="nav-link">Preguntas frecuentes</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}#servicios" class="header-services-cta button button-primary min-h-11 px-4 sm:px-5">
                        <span class="sm:hidden">Lecturas</span>
                        <span class="hidden sm:inline">Encontrar mi lectura</span>
                    </a>

                    <details class="mobile-menu relative lg:hidden">
                        <summary class="icon-button" aria-label="Abrir menú">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M5 7h14M5 12h14M5 17h14" stroke-linecap="round" />
                            </svg>
                        </summary>
                        <nav class="mobile-menu-panel" aria-label="Navegación móvil">
                            <a href="{{ route('home') }}">Inicio</a>
                            <a href="{{ route('home') }}#servicios">Lecturas y precios</a>
                            <a href="{{ route('home') }}#tirada">Tirada de muestra</a>
                            <a href="{{ route('home') }}#conocela">Diosa Mística</a>
                            <a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a>
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="contenido">
            <section class="service-detail-hero" aria-labelledby="service-title">
                <div class="mystic-container grid items-start gap-10 py-16 sm:py-24 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:py-28">
                    <div class="relative z-10 max-w-2xl">
                        <a href="{{ route('home') }}#servicios" class="service-back-link">
                            <span aria-hidden="true">←</span>
                            Comparar todas las lecturas
                        </a>
                        <p class="eyebrow mt-8">
                            <span aria-hidden="true">✦</span>
                            {{ $readingService['eyebrow'] }}
                        </p>
                        <h1 id="service-title" class="mt-5 font-mystic text-[clamp(3.2rem,11vw,5.8rem)] leading-[0.9] font-medium tracking-[-0.035em] text-mystic-ivory">
                            {{ $readingService['name'] }}
                        </h1>
                        <p class="mt-6 max-w-xl text-base leading-8 text-mystic-ivory/72 sm:text-lg">{{ $readingService['hook'] }} {{ $readingService['summary'] }}</p>

                        @isset($readingService['status'])
                            <p class="service-status mt-6 w-fit">{{ $readingService['status'] }}</p>
                        @endisset

                        <div class="mt-9 grid gap-3 sm:flex sm:flex-wrap sm:items-center">
                            @php
                                $whatsappNumber = '18096373939';
                                $whatsappGreeting = 'Buenas, estoy interesado/a en la '.$readingService['name'].'.';
                                $whatsappInfoUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappGreeting.' Me gustaría conocer los detalles para contratarla.');
                                $whatsappReadyUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappGreeting.' Estoy listo/a para coordinar el pago.');
                            @endphp
                            <a href="{{ $whatsappReadyUrl }}" target="_blank" rel="noopener" class="button button-gold w-full sm:w-auto" data-booking-confirmation data-service-name="{{ $readingService['name'] }}">Estoy listo para contratar</a>
                            <a href="{{ $whatsappInfoUrl }}" target="_blank" rel="noopener" class="button button-secondary w-full sm:w-auto" data-booking-confirmation data-service-name="{{ $readingService['name'] }}">Preguntar antes de pagar</a>
                        </div>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-mystic-lavender">Escríbenos solo cuando quieras coordinar el pago o cuando ya hayas pagado. WhatsApp: <a class="underline underline-offset-4" href="tel:+18096373939">+1 (809) 637-3939</a>.</p>
                    </div>

                    <div class="service-detail-visual">
                        <figure class="service-detail-photo">
                            <img src="{{ asset($readingService['image']) }}" alt="{{ $readingService['image_alt'] }}" width="1024" height="1536" fetchpriority="high">
                            <figcaption><span aria-hidden="true">✦</span> Un espacio para mirar hacia dentro</figcaption>
                        </figure>
                        <aside class="service-detail-card" aria-label="Detalles de {{ $readingService['name'] }}">
                            <div class="service-detail-symbol" aria-hidden="true">
                                <span>✦</span>
                                <span>☾</span>
                                <span>✦</span>
                            </div>
                            <p class="service-label">Valor de la lectura</p>
                            <p class="service-detail-price">US${{ number_format($readingService['price_cents'] / 100, 0) }}</p>
                            <ul class="service-detail-list">
                                @foreach ($readingService['details'] as $detail)
                                    <li><span aria-hidden="true">✦</span> {{ $detail }}</li>
                                @endforeach
                            </ul>
                            <p class="service-detail-note">Reservas en línea próximamente. Por ahora, coordina el pago por WhatsApp.</p>
                        </aside>
                    </div>
                </div>
            </section>

            <section class="section-shell py-20 sm:py-24" aria-labelledby="how-to-book-title">
                <div class="mystic-container">
                    <div class="section-heading">
                        <p class="eyebrow justify-center">Antes de escribir</p>
                        <h2 id="how-to-book-title">Tu contratación, en tres momentos</h2>
                        <p>Lee los detalles con calma. Cuando tengas claro que esta es tu lectura, WhatsApp será el siguiente paso.</p>
                    </div>

                    <div class="service-process-grid mt-12">
                        <article class="service-process-card">
                            <span class="service-process-number">01</span>
                            <h3>Elige tu espacio</h3>
                            <p>Confirma que el formato y el valor de {{ $readingService['name'] }} responden a lo que quieres explorar.</p>
                        </article>
                        <article class="service-process-card">
                            <span class="service-process-number">02</span>
                            <h3>Coordina el pago</h3>
                            <p>Usa el botón de WhatsApp para solicitar los datos de pago o avisar que ya realizaste tu transferencia.</p>
                        </article>
                        <article class="service-process-card">
                            <span class="service-process-number">03</span>
                            <h3>Recibe confirmación</h3>
                            <p>Te responderemos para confirmar el pago, la disponibilidad y los detalles de tu sesión.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section-shell py-20 sm:py-24" aria-labelledby="other-services-title">
                <div class="mystic-container">
                    <div class="section-heading">
                        <p class="eyebrow justify-center">Compara antes de decidir</p>
                        <h2 id="other-services-title">Encuentra la lectura adecuada para tu momento</h2>
                        <p>Cada formato responde a una necesidad distinta. Revisa las opciones y elige con confianza.</p>
                    </div>

                    <div class="mt-12 grid gap-5 md:grid-cols-2">
                        @foreach ($readingServices as $service)
                            @continue($service['slug'] === $readingService['slug'])

                            <a href="{{ route('services.show', $service['slug']) }}" class="service-related-card">
                                <span>
                                    <small>{{ $service['eyebrow'] }}</small>
                                    <strong>{{ $service['name'] }}</strong>
                                </span>
                                <span>
                                    <b>US${{ number_format($service['price_cents'] / 100, 0) }}</b>
                                    <span aria-hidden="true">↗</span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="service-contact-panel">
                        <div>
                            <p class="eyebrow">¿Ya decidiste?</p>
                            <h2>Conversemos cuando estés listo/a para pagar</h2>
                            <p>WhatsApp está disponible para información de pago, confirmación de transferencia o cualquier detalle final sobre tu lectura.</p>
                        </div>
                        <a href="{{ $whatsappReadyUrl }}" target="_blank" rel="noopener" class="button button-gold">Abrir WhatsApp <span aria-hidden="true">↗</span></a>
                    </div>
                    <p class="payment-note">Métodos previstos para las reservas: PayPal y transferencias a Banco BHD, Banco Popular o Banreservas. La disponibilidad se confirma por WhatsApp.</p>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="mystic-container flex flex-col gap-5 py-10 text-sm text-mystic-ivory/55 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="brand w-fit" aria-label="Diosa Mística, volver al inicio">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 44 44" class="size-full" fill="none">
                            <path d="M4.5 22s6.4-10 17.5-10 17.5 10 17.5 10-6.4 10-17.5 10S4.5 22 4.5 22Z" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="22" cy="22" r="5.2" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="22" cy="22" r="2" fill="currentColor" />
                            <path d="M22 7.5v2.3M22 34.2v2.3M7.5 22H5.2M38.8 22h-2.3" stroke="currentColor" stroke-linecap="round" stroke-width="1.2" />
                        </svg>
                    </span>
                    <span class="font-mystic text-xl font-semibold tracking-[0.18em] text-mystic-ivory">DIOSA MÍSTICA</span>
                </a>
                <p>© {{ date('Y') }} Diosa Mística · Lectura simbólica · Reservas próximamente</p>
            </div>
        </footer>

        <dialog class="booking-confirmation-modal" data-booking-modal aria-labelledby="booking-confirmation-title">
            <div class="booking-confirmation-panel" role="document">
                <button type="button" class="booking-confirmation-close" data-booking-cancel aria-label="Cerrar confirmación">×</button>
                <span class="booking-confirmation-sigil" aria-hidden="true">✦</span>
                <p class="eyebrow">Antes de continuar</p>
                <h2 id="booking-confirmation-title">¿Deseas conversar sobre tu lectura?</h2>
                <p data-booking-message>WhatsApp está disponible para coordinar el pago y reservar tu espacio.</p>
                <div class="booking-confirmation-actions">
                    <button type="button" class="button button-gold" data-booking-accept>Aceptar y abrir WhatsApp</button>
                    <button type="button" class="button button-secondary" data-booking-cancel>Cancelar</button>
                </div>
            </div>
        </dialog>
    </body>
</html>
