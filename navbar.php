<?php
error_reporting(0);

if (isset($title)) {
    $session_id = $_SESSION["user_id"];
    $sql_usuario = mysqli_query($con, "select * from users where user_id ='$session_id'");
    $rw_usuario = mysqli_fetch_array($sql_usuario);
    $is_admin = $rw_usuario['is_admin'];

    $nav_items = array(
        array('href' => 'facturas.php', 'label' => 'Remisiones', 'icon' => 'bx-receipt', 'active' => $active_facturas),
        array('href' => 'servicios_integrales.php', 'label' => 'Servicios', 'icon' => 'bx-briefcase-alt-2', 'active' => $active_servicios),
        array('href' => 'productos.php', 'label' => 'Productos', 'icon' => 'bx-package', 'active' => $active_productos),
    );

    if ($is_admin == 4 || $is_admin == 1 || $is_admin == 3) {
        $nav_items[] = array('href' => 'reporte_materiales.php', 'label' => 'Materiales', 'icon' => 'bx-layer', 'active' => $active_materiales);
        $nav_items[] = array('href' => 'consumo_consignas.php', 'label' => 'Consignas', 'icon' => 'bx-transfer-alt', 'active' => $active_consignas);
          $nav_items[] = array('href' => 'almacenes.php', 'label' => 'Almacen', 'icon' => 'bx-store', 'active' => $active_almacen);
    } else {
        $nav_items[] = array('href' => 'reporte_materiales.php', 'label' => 'Materiales', 'icon' => 'bx-layer', 'active' => $active_materiales);
        $nav_items[] = array('href' => 'clientes.php', 'label' => 'Clientes', 'icon' => 'bx-id-card', 'active' => $active_clientes);
    }

    if ($is_admin == 1) {
        $nav_items[] = array('href' => 'reporte_facturacion.php', 'label' => 'Facturacion', 'icon' => 'bx-bar-chart-alt-2', 'active' => $active_reporte);
        $nav_items[] = array('href' => 'servicio_logs.php', 'label' => 'Auditoria', 'icon' => 'bx-search-alt', 'active' => $active_logs);
        $nav_items[] = array('href' => 'almacenes.php', 'label' => 'Almacen', 'icon' => 'bx-store', 'active' => $active_almacen);
        $nav_items[] = array('href' => 'claves_servicios.php', 'label' => 'Claves', 'icon' => 'bx-list-ul', 'active' => $active_claves);
        $nav_items[] = array('href' => 'usuarios.php', 'label' => 'Usuarios', 'icon' => 'bx-user', 'active' => $active_usuarios);
    }
?>
    <header class="app-header">
        <nav class="app-nav" aria-label="Menu principal">
            <a href="facturas.php" class="app-brand" aria-label="Ir al inicio">
                <img src="img/1653626297_logo.png" alt="" class="app-brand__icon">
                <!-- <span class="app-brand__text"><?php echo htmlspecialchars($title); ?></span> -->
            </a>

            <button class="nav-toggle" type="button" id="nav-toggle" aria-label="Abrir menu" aria-controls="nav-menu" aria-expanded="false">
                <i class="bx bx-menu" aria-hidden="true"></i>
            </button>

            <div class="nav__menu" id="nav-menu">
                <div class="nav__mobile-head">
                    <span>Menu</span>
                    <button class="nav-close" type="button" id="nav-close" aria-label="Cerrar menu">
                        <i class="bx bx-x" aria-hidden="true"></i>
                    </button>
                </div>
                <ul class="nav__list">
                    <?php foreach ($nav_items as $item) { ?>
                        <li class="nav__item">
                            <a href="<?php echo $item['href']; ?>" class="nav__link <?php echo $item['active']; ?>">
                                <i class="bx <?php echo $item['icon']; ?> nav__icon" aria-hidden="true"></i>
                                <span class="nav__name"><?php echo $item['label']; ?></span>
                            </a>
                        </li>
                    <?php } ?>
                    <li class="nav__item">
                        <a href="login.php?logout" class="nav__link nav__link--logout">
                            <i class="bx bx-power-off nav__icon" aria-hidden="true"></i>
                            <span class="nav__name">Salir</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="nav-backdrop" id="nav-backdrop" aria-hidden="true"></div>
    </header>
    <script>
        (function () {
            var toggle = document.getElementById('nav-toggle');
            var close = document.getElementById('nav-close');
            var menu = document.getElementById('nav-menu');
            var backdrop = document.getElementById('nav-backdrop');
            if (!toggle || !menu || !backdrop) {
                return;
            }

            function setMenu(open) {
                document.body.classList.toggle('nav-open', open);
                menu.classList.toggle('nav__menu--open', open);
                backdrop.classList.toggle('nav-backdrop--show', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.setAttribute('aria-label', open ? 'Cerrar menu' : 'Abrir menu');
            }

            toggle.addEventListener('click', function () {
                setMenu(!menu.classList.contains('nav__menu--open'));
            });

            if (close) {
                close.addEventListener('click', function () {
                    setMenu(false);
                });
            }

            backdrop.addEventListener('click', function () {
                setMenu(false);
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMenu(false);
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setMenu(false);
                }
            });
        })();
    </script>
<?php
}
?>
