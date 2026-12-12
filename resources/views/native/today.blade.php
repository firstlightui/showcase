<firstlight:list class="w-full flex-1 bg-theme-background">
    <firstlight:list-section header="Today widget" footer="Add it to the Home Screen, or the Lock Screen on iOS. A locked iPhone shows Appointment today instead of the patients' names, and the countdown keeps going with the app closed. Tapping the widget opens this screen.">
        <firstlight:list-item headline="Now showing" :supporting="$showing" leading-icon="widgets" leading-icon-ios="square.grid.2x2" leading-icon-android="widgets" leading-icon-tone="info" @press="refresh" />
        <firstlight:list-item headline="Fill the widget" supporting="Next appointment in 25 minutes" leading-icon="refresh" leading-icon-ios="arrow.clockwise" leading-icon-android="refresh" leading-icon-tone="success" @press="fill" />
        <firstlight:list-item headline="Bring it forward" supporting="Next appointment in 2 minutes" leading-icon="schedule" leading-icon-ios="clock" leading-icon-android="schedule" leading-icon-tone="warning" @press="soon" />
    </firstlight:list-section>

    <firstlight:list-section header="Running late" footer="The widget's button runs a PHP action without opening the app, even when it is closed.">
        <firstlight:list-item headline="Last pressed" :supporting="$lateAt ?? 'Not yet'" leading-icon="history" leading-icon-ios="clock.arrow.circlepath" leading-icon-android="history" leading-icon-tone="warning" @press="refresh" />
    </firstlight:list-section>
</firstlight:list>
