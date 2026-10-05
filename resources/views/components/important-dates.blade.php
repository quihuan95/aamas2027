<section class="bg-primary/5 py-20" id="dates">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Important
                Dates <span class="text-primary">(GMT+7)</span></h2>
        </div>
        <div class="grid gap-6 md:grid-cols-4 dateline-container">
            <!-- Date Card 1 -->
            <div
                class="relative flex flex-col items-center rounded-xl bg-white p-6 shadow-sm text-center border-t-4 border-primary">
                <div class="mb-2 text-2xl font-bold uppercase tracking-wider text-primary dateline-counter">Dateline 1</div>
                <h3 class="text-xl font-bold text-gray-900">July 30, 2026</h3>
                <p class="mt-2 text-sm text-gray-500">Submission Deadline</p>
            </div>
            <!-- Date Card 2 -->
            <div
                class="relative flex flex-col items-center rounded-xl bg-white p-6 shadow-sm text-center border-t-4 border-primary/70">
                <div class="mb-2 text-2xl font-bold uppercase tracking-wider text-primary dateline-counter">Dateline 2</div>
                <h3 class="text-xl font-bold text-gray-900">September 24, 2026</h3>
                <p class="mt-2 text-sm text-gray-500">Notification of Acceptance</p>
            </div>
            <!-- Date Card 3 -->
            <div
                class="relative flex flex-col items-center rounded-xl bg-white p-6 shadow-sm text-center border-t-4 border-primary/40">
                <div class="mb-2 text-2xl font-bold uppercase tracking-wider text-primary dateline-counter">Dateline 3</div>
                <h3 class="text-xl font-bold text-gray-900">October 07, 2026</h3>
                <p class="mt-2 text-sm text-gray-500">Camera-Ready Submission</p>
            </div>
            <!-- Date Card 4 -->
            <div
                class="relative flex flex-col items-center rounded-xl bg-white p-6 shadow-sm text-center border-t-4 border-primary/20">
                <div class="mb-2 text-2xl font-bold uppercase tracking-wider text-primary dateline-counter">Dateline 4</div>
                <h3 class="text-xl font-bold text-gray-900">December 09-10, 2026</h3>
                <p class="mt-2 text-sm text-gray-500">Conference Date & Place</p>
            </div>
        </div>
    </div>
</section>

<script>
    const dates = [
        {
            title: 'Dateline 1',
            date: 'July 30, 2026',
            description: 'Submission Deadline'
        },
        {
            title: 'Dateline 2',
            date: 'September 24, 2026',
            description: 'Notification of Acceptance'
        },
        {
            title: 'Dateline 3',
            date: 'October 07, 2026',
            description: 'Camera-Ready Submission'
        },
        {
            title: 'Dateline 4',
            date: 'December 10, 2026',
            description: 'Conference Date & Place'
        }
    ];

    const datelineContainer = document.querySelector('.dateline-container');
    const datelineCounter = document.querySelectorAll('.dateline-counter');

    datelineCounter.forEach((counter, index) => {
        const date = dates[index];
        const oneDay = 24 * 60 * 60 * 1000;
        const dateline = new Date(date.date);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const daysLeft = Math.round((dateline - today) / oneDay);

        counter.textContent = daysLeft > 0 ? `D-${daysLeft}` : (daysLeft === 0 ? 'D-Day' : 'Passed');
    });
</script>

