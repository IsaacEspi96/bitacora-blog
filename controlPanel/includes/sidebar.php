<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="./index.html" class="brand-link">
        <!--begin::Brand Image-->
        <img
            src=""
            alt="AdminLTE Logo"
            class="brand-image opacity-75 shadow"
        />
        <!--end::Brand Image-->
        <!--begin::Brand Text-->
        <span class="brand-text fw-light">Blog</span>
        <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
        <!--begin::Sidebar Menu-->
        <ul
            class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            data-accordion="false"
            id="menuIzquierdo"
        >
            
            <li class="nav-item">
                <a href="index.php?seccion=perfil" class="nav-link">
                    <i class="bi bi-person-circle"></i>
                    <p>Mi Perfil</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="index.php?seccion=articulos" class="nav-link">
                    <i class="bi bi-newspaper"></i>
                    <p>Artículos</p>
                </a>
            </li>

        </ul>
        <!--end::Sidebar Menu-->

        <!-- Docs CTA (bottom of sidebar) -->
        <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
            <a
            href="../index.php"
            class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2"
            >
            <i class="bi bi-book" aria-hidden="true"></i>
            Ir al Blog
            </a>
        </div>
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->


<script>

$(document).ready(function(){

    $.ajax({
            method: "POST",
            url: "controladores/controladorMenuAdmin.php",
            data: {
                'orden': 'botonesAdmin'
            }
        }).done(function(respuesta){
            //console.log(respuesta);
            respuesta = JSON.parse(respuesta);

            if(respuesta.idRol == 1){
                // Si es admin, añadimos más botones a la sidebar
                $('#menuIzquierdo').append(respuesta.botones);
            }else if(respuesta.idRol == 3){
                // Si es lector, lo redirigimos al blog
                window.location.href = respuesta.redireccion;
            }

        }); // Fin función done
    
}); // Fin document.ready


</script>