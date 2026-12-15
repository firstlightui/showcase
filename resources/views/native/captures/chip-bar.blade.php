{{-- No peek, so every capture shows the row at rest. --}}
<native:scroll-view class="w-full flex-1 bg-theme-background">
    <native:column class="w-full p-5 gap-4">
        <native:text class="text-lg font-semibold text-theme-on-surface">Graham McKenzie · Bed 12 · Ward 4B</native:text>
        <native:text class="text-sm text-theme-on-surface">St Vincent's Private Fitzroy</native:text>
        <firstlight:chip-bar a11y-label="Bill details">
            <firstlight:date-picker native:model="serviceDate" label="DOS" display-text="Today" />
            <firstlight:select :options="['shah' => 'Dr Priya Shah (2345673B)', 'pham' => 'Dr Anh Pham (2087411K)']" native:model="provider" label="Provider" />
            <firstlight:select :options="['mbs' => 'MBS 2026', 'ama' => 'AMA List']" native:model="feeSchedule" label="Fee schedule" />
            <firstlight:select :options="['r3102' => '#3102 Dr Anh Pham', 'none' => 'No referral']" native:model="referral" label="Referral" />
        </firstlight:chip-bar>
    </native:column>
</native:scroll-view>
