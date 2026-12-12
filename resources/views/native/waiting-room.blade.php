<firstlight:list class="w-full flex-1 bg-theme-background">
    <firstlight:list-section header="Live Activity" footer="Shows on the Lock Screen and in the Dynamic Island on iOS, and as a Live Update on Android. The doctor's name is hidden while the phone is locked, and the countdown keeps going with the app closed.">
        <firstlight:list-item headline="Now showing" :supporting="$showing" leading-icon="schedule" leading-icon-ios="clock.fill" leading-icon-android="schedule" leading-icon-tone="info" @press="refresh" />
        <firstlight:list-item headline="Check in" supporting="3 ahead of you, about 15 minutes" leading-icon="login" leading-icon-ios="person.crop.circle.badge.checkmark" leading-icon-android="how_to_reg" leading-icon-tone="success" @press="checkIn" />
        <firstlight:list-item headline="Move up the queue" supporting="1 ahead of you, about 4 minutes" leading-icon="arrow_upward" leading-icon-ios="arrow.up.circle" leading-icon-android="arrow_upward" leading-icon-tone="info" @press="advance" />
        <firstlight:list-item headline="Finish the visit" supporting="Ends the activity" leading-icon="check" leading-icon-ios="checkmark.circle" leading-icon-android="task_alt" leading-icon-tone="danger" @press="finish" />
    </firstlight:list-section>

    <firstlight:list-section header="Running late" footer="The activity's button runs a PHP action without opening the app, even when it is closed.">
        <firstlight:list-item headline="Last pressed" :supporting="$lateAt ?? 'Not yet'" leading-icon="history" leading-icon-ios="clock.arrow.circlepath" leading-icon-android="history" leading-icon-tone="warning" @press="refresh" />
    </firstlight:list-section>
</firstlight:list>
