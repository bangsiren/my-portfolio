<button
    type="button"
    class="theme-toggle{{ isset($class) ? ' ' . $class : '' }}"
    data-theme-toggle
    aria-label="{{ __('theme.switch_to_light') }}"
    data-label-light="{{ __('theme.switch_to_light') }}"
    data-label-dark="{{ __('theme.switch_to_dark') }}"
>
    <i class="fa-solid fa-sun theme-toggle__icon theme-toggle__icon--light" aria-hidden="true"></i>
    <i class="fa-solid fa-moon theme-toggle__icon theme-toggle__icon--dark" aria-hidden="true"></i>
</button>
