<native:scroll-view class="w-full flex-1 bg-theme-background">
    <native:column class="w-full p-4 gap-5 pb-8">
        <native:text class="text-sm text-theme-on-surface">On-device checks: the row slides a little toward Fee schedule and back shortly after the screen opens. Peek again sends a new token. Touching the row during the peek leaves it where your finger puts it. With Reduce Motion (iOS) or Remove animations (Android) on, the row stays still.</native:text>

        <native:column class="w-full gap-2">
            <native:text class="text-sm font-semibold text-theme-on-surface">Bill details</native:text>
            <firstlight:chip-bar a11y-label="Bill details" :peek="'bill-'.$opening">
                <firstlight:date-picker native:model="serviceDate" label="DOS" />
                <firstlight:select :options="$providers" native:model="provider" label="Provider" />
                <firstlight:select :options="$feeSchedules" native:model="feeSchedule" label="Fee schedule" />
                <firstlight:select :options="$referrals" native:model="referral" label="Referral" />
            </firstlight:chip-bar>
            <native:text class="text-sm text-theme-on-surface">PHP accepted state: {{ $serviceDate }} · {{ $provider }} · {{ $feeSchedule }} · {{ $referral }}</native:text>
        </native:column>

        <firstlight:button label="Peek again" variant="secondary" @press="reopen" />
    </native:column>
</native:scroll-view>
