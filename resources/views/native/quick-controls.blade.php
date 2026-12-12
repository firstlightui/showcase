<firstlight:list class="w-full flex-1 bg-theme-background">
    <firstlight:list-section header="Clinic open" footer="Add it to Control Center on iOS or Quick Settings on Android. Switching it there runs a PHP action, even with the app closed, after the phone is unlocked.">
        <firstlight:list-item headline="Now" :supporting="$clinic" leading-icon="power_settings_new" leading-icon-ios="door.left.hand.open" leading-icon-android="power_settings_new" leading-icon-tone="info" @press="refresh" />
        <firstlight:list-item headline="Open the clinic" supporting="Turns the control on" leading-icon="lock_open" leading-icon-ios="lock.open" leading-icon-android="lock_open" leading-icon-tone="success" @press="openClinic" />
        <firstlight:list-item headline="Close the clinic" supporting="Turns the control off" leading-icon="lock" leading-icon-ios="lock" leading-icon-android="lock" leading-icon-tone="danger" @press="closeClinic" />
    </firstlight:list-section>

    <firstlight:list-section header="Start visit" footer="A button control. Pressing it runs a PHP action without opening the app.">
        <firstlight:list-item headline="Last pressed" :supporting="$visitStartedAt ?? 'Not yet'" leading-icon="history" leading-icon-ios="clock.arrow.circlepath" leading-icon-android="history" leading-icon-tone="warning" @press="refresh" />
    </firstlight:list-section>

    <firstlight:list-section header="Today" footer="A button control that opens the app at the Today screen. On a locked phone it asks for the passcode first." />
</firstlight:list>
