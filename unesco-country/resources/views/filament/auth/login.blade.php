<div class="admin-login">
    <aside class="admin-login-intro">
        <a href="{{ url('/en') }}" class="admin-login-wordmark"><img src="{{ url('/unesco-icon.png') }}" alt="UNESCO"><span>ZIMNATCOM</span></a>
        <div><p class="admin-login-kicker">Zimbabwe National Commission for UNESCO</p><h1>The website,<br>in your hands.</h1><p>Keep the public informed. Update stories, notices, programmes and the work of the Commission.</p></div>
        <span class="admin-login-caption">Website administration</span>
    </aside>
    <main class="admin-login-main"><div class="admin-login-form">
        <p class="admin-login-mobile">ZIMNATCOM · Website administration</p>
        <h2>Sign in</h2><p class="admin-login-description">Use your administrator username or email address.</p>
        {{ $this->content }}
        <a href="{{ url('/en') }}" class="admin-login-back">← Back to the website</a>
        <p class="admin-login-copyright">© {{ date('Y') }} Zimbabwe National Commission for UNESCO</p>
    </div></main>
</div>
