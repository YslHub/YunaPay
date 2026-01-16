<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in">
    {{-- 1. INCOME --}}
    <x-leaderboard-podium
        :users="$topIncome"
        title="Top Income"
        icon="iconleaderboard/leaderboardincome.png"
        valueField="leaderboard_val"
        :formatMoney="true"
    />
    {{-- 2. SPENDER --}}
    <x-leaderboard-podium
        :users="$topSpender"
        title="Top Spender"
        icon="iconleaderboard/leaderboardspend.png"
        valueField="leaderboard_val"
        :formatMoney="true"
    />
    {{-- 3. SOLD --}}
    <x-leaderboard-podium
        :users="$topSold"
        title="Top Item Sold"
        icon="iconleaderboard/leaderboardsold.png"
        valueField="leaderboard_val"
        :formatMoney="false"
    />
    {{-- 4. LEVELS --}}
    <x-leaderboard-podium
        :users="$topLevels"
        title="Top Level"
        icon="iconleaderboard/leaderboardlevels.png"
        valueField="leaderboard_val"
        :formatMoney="false"
    />
</div>
