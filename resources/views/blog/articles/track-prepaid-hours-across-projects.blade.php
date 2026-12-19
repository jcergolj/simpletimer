<p>A client can have one prepaid allowance and several projects. Track each entry under the project it belongs to, then combine the hours at the client level.</p>

<h2>Set one allowance for the client</h2>
<p>In SimpleTimer, open <strong>Clients</strong>, edit the client, and enter <strong>Monthly allowance (hours)</strong>. For 10 hours 30 minutes, enter <code>10.5</code>. A monthly retainer counts completed time across that client’s projects, with no rollover. Set the reset timezone in <strong>Settings → Preferences</strong>.</p>

<figure class="rounded-xl border border-[var(--color-border)] bg-white p-3 sm:p-4">
    <a href="{{ asset('screenshots/retainers-client.webp') }}" class="block cursor-zoom-in rounded-lg" aria-label="View the full-size client allowance screenshot">
        <img src="{{ asset('screenshots/retainers-client.webp') }}" alt="Edit Client in SimpleTimer showing a 10.5-hour monthly allowance" class="block h-auto w-full rounded-lg" loading="lazy" width="574" height="264">
    </a>
    <figcaption class="mt-3 text-sm">Set the allowance once on the client and keep logging time to individual projects.</figcaption>
</figure>

<h2>Check where the time went</h2>
<p>Say a client buys 10h 30m. You log 3h on website updates, 2h 30m on email campaigns, and 1h on support. That’s 6h 30m used, leaving 4h.</p>
<p>Run a SimpleTimer report filtered to the client and the period you’re checking. Leave the project filter empty to include every project. See the report for the breakdown and the Retainers page for the remaining calendar-month balance. If an entry crosses the reset boundary, SimpleTimer splits its duration between the two retainer months; check that entry when reconciling a date-filtered report.</p>

<h2 id="spreadsheet">Use a spreadsheet for exceptions</h2>
<p>For a custom billing period or an agreement covering only some projects, export the report to CSV. In your sheet, keep one row per project and enter its covered hours as a duration. For this example the three values are <code>3:00</code>, <code>2:30</code>, and <code>1:00</code>. Sum those cells and subtract the result from <code>10:30</code>. If your spreadsheet supports it, use a duration format such as <code>[h]:mm</code> so totals don’t wrap at 24 hours.</p>
<p>You decide which entries count, adjust any entry that spans your custom boundary, and record any credit you carry forward. The automatic retainer balance includes all completed work for the client; it doesn’t exclude individual projects. If the agreement covers only selected work, use the filtered report and your sheet as the balance you share.</p>
<p>How do you split prepaid time across projects? <a href="{{ route('home') }}#contact" class="underline underline-offset-4">Tell us how you do it</a>.</p>
