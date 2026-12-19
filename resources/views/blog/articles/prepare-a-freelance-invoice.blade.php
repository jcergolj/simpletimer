<p>A good invoice lets a client see what they’re paying for without reading every time entry. Use your time report to check the details first, then summarise the work on the invoice.</p>

<h2>Check the client and date range</h2>
<p>Run a report for one client and the billing period you agreed on. Scan for duplicate entries, work already invoiced, and time you agreed not to charge. Fix the source entries if they’re wrong so your report and invoice tell the same story.</p>

<figure class="rounded-xl border border-[var(--color-border)] bg-white p-3 sm:p-4">
    <a href="{{ asset('screenshots/reports.png?v=2') }}" class="block cursor-zoom-in rounded-lg" aria-label="View the full-size report screenshot">
        <img src="{{ asset('screenshots/reports.png?v=2') }}" alt="SimpleTimer report showing project totals, hourly rates, and a CSV export button" class="block h-auto w-full rounded-lg" loading="lazy" width="1280" height="1000">
    </a>
    <figcaption class="mt-3 text-sm">
        Use project totals to draft invoice lines and the detailed entries to double-check them.
    </figcaption>
</figure>

<h2>Group work by project and rate</h2>
<p>If you charge €80 per hour for website updates, 3 hours 30 minutes is 3.5 hours, or €280 before any applicable tax. If support is billed at a different rate, give it its own line. Apply any agreed rounding rule consistently; don’t round each task unless that’s what you agreed with the client.</p>
<p>For a prepaid client, don’t invoice the included hours again. Use the retainer balance to check usage, then itemize only extra work the client has approved at the agreed rate. If the balance is low but extra hours aren’t approved yet, <a href="{{ route('blog.show', 'what-to-say-when-prepaid-hours-run-low') }}" class="underline underline-offset-4">ask for approval before you go over</a>.</p>

<h2>Send the summary and keep the detail</h2>
<p>A line such as “Website updates, 1–15 June — 3.5 hours × €80” is easier to check than “Consulting — €280.” Create the invoice in your invoicing tool, and attach the client-filtered time report if they need the breakdown. Check the export for internal notes before sharing it.</p>
<p>Save a copy of the report with the invoice and record the last date billed. You’ll have a clear starting point for the next invoice and a record if the client asks about a charge later.</p>
