<p>Use <strong>one allowance for the client</strong> and log time under <strong>each project</strong>. That gives you one balance to share and a breakdown of where the hours went.</p>

<x-documentation.demo file="filter-and-export-report" label="Watch: Run one report for the client’s work" alt="Filter a report by client and dates, then run it and find Export CSV." height="800" />

<h2>Set one allowance for the client</h2>
<p>In SimpleTimer, open <strong>Clients → Edit → Retainer settings</strong> and enter the <strong>Monthly allowance (hours)</strong>. For 10 hours 30 minutes, enter <code>10.5</code>.</p>
<p>Completed time across all of the client’s projects counts toward the allowance. It resets monthly without rollover. Set the reset timezone in <strong>Settings → Preferences</strong>.</p>

<h2>See the project breakdown without splitting the balance</h2>
<p>With a 10h 30m allowance, you log 3h on website updates, 2h 30m on email campaigns, and 1h on support. That’s <strong>6h 30m used and 4h left</strong>.</p>
<p>Filter the report by client and dates, then <strong>leave Project blank</strong> to include all projects. Check the Retainers page for the remaining calendar-month balance.</p>
<p>If an entry crosses the monthly reset, SimpleTimer splits the time between the two retainer months. Check that entry separately when reconciling a date-filtered report.</p>

<h2 id="spreadsheet">Use a spreadsheet when only some projects count</h2>
<p>For a custom period or an agreement covering selected projects, <strong>export the report to CSV</strong>. In your sheet, keep one row per covered project. In this example, add <code>3:00</code>, <code>2:30</code>, and <code>1:00</code>, then subtract the sum from <code>10:30</code>.</p>
<p>Adjust entries that span your custom reset and record any credit you carry forward. Use a duration format such as <code>[h]:mm</code> so totals don’t wrap at 24 hours. <strong>Share the balance from your sheet</strong> if the retainer excludes some of the client’s projects.</p>
<p>How do you split prepaid time across projects? <a href="{{ route('home') }}#contact" class="underline underline-offset-4">Tell us how you do it</a>.</p>
