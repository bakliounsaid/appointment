<x-layouts.client.app>
    <main class="error-page" aria-labelledby="error-title">
        <div class="error-page__pattern" aria-hidden="true"></div>

        <section class="error-page__content">
            <p class="error-page__eyebrow">Chaima Rideaux</p>
            <div class="error-page__number" aria-hidden="true">404</div>
            <div class="error-page__rule"></div>
            <h1 id="error-title">{{ __('Page not found') }}</h1>
            <p class="error-page__message">
                {{ __('The page you are looking for may have moved or no longer exists.') }}
            </p>
            <div class="error-page__actions">
                <a class="error-page__button error-page__button--primary" href="{{ route('client.home') }}">
                    {{ __('Back to home') }}
                </a>
                <button class="error-page__button error-page__button--secondary" type="button"
                    onclick="window.history.back()">
                    {{ __('Go back') }}
                </button>
            </div>
        </section>
    </main>
</x-layouts.client.app>
