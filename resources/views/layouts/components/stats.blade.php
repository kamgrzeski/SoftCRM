<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-green-500 text-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <i class="fas fa-user-friends fa-2x"></i>
            <div class="ml-4">
                <h2 class="text-lg font-bold">Clients: {{ $metrics['countClients'] }} ({{ $metrics['deactivatedClients'] }})</h2>
                <p class="text-sm">{{ $metrics['clientsInLatestMonth'] }}% increase in 30 days.</p>
            </div>
        </div>
    </div>

    <div class="bg-blue-500 text-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <i class="fas fa-building fa-2x"></i>
            <div class="ml-4">
                <h2 class="text-lg font-bold">Companies: {{ $metrics['countCompanies'] }} ({{ $metrics['deactivatedCompanies'] }})</h2>
                <p class="text-sm">{{ $metrics['companiesInLatestMonth'] }}%% increase in 30 days.</p>
            </div>
        </div>
    </div>

    <div class="bg-red-500 text-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <i class="fas fa-users fa-2x"></i>
            <div class="ml-4">
                <h2 class="text-lg font-bold">Employees: {{ $metrics['countFinances'] }}({{ $metrics['deactivatedEmployees'] }})</h2>
                <p class="text-sm">{{ $metrics['employeesInLatestMonth'] }}% increase in 30 days.</p>
            </div>
        </div>
    </div>

    <div class="bg-orange-500 text-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <i class="fas fa-paperclip fa-2x"></i>
            <div class="ml-4">
                <h2 class="text-lg font-bold">Deals: {{ $metrics['countDeals'] }} ({{ $metrics['deactivatedDeals'] }})</h2>
                <p class="text-sm">{{ $metrics['dealsInLatestMonth'] }}% increase in 30 days.</p>
            </div>
        </div>
    </div>
</div>
