<svg class="icono-ui" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($nombre)
@case('marca')<path d="M12 2 3 6v5c0 5 3.7 9 9 11 5.3-2 9-6 9-11V6Z"/><path d="m8 12 3 3 5-6"/>@break
@case('panel')<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>@break
@case('archivo')<path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6m-6 4h6"/>@break
@case('persona')<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>@break
@case('areas')<path d="M3 21V8l9-5 9 5v13M1 21h22M9 21v-5h6v5M7 10h2m6 0h2"/>@break
@case('balanza')<path d="M12 3v18M8 21h8M4 7h16M6 7l-4 7h8L6 7Zm12 0-4 7h8l-4-7Z"/>@break
@case('mas')<path d="M12 5v14M5 12h14"/>@break
@case('salir')<path d="M10 3H4v18h6m4-5 5-4-5-4m-5 4h10"/>@break
@case('luna')<path d="M20.5 14A9 9 0 0 1 10 3.5 9 9 0 1 0 20.5 14Z"/>@break
@case('sol')<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2m0-14-2 2M7 17l-2 2"/>@break
@case('reloj')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>@break
@case('mensaje')<path d="M3 4h18v13H9l-6 4zM7 8h10M7 12h7"/>@break
@case('alerta')<path d="m12 3 10 18H2zM12 9v5m0 3v.1"/>@break
@case('check')<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>@break
@case('flecha')<path d="M5 12h14m-6-6 6 6-6 6"/>@break
@endswitch
</svg>
