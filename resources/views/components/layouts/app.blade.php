<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIE Dashboard - Controle de Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @livewireStyles
</head>
<body class="bg-dark text-light min-vh-100">

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <nav class="col-2 bg-body-tertiary min-vh-100 border-end p-0 position-fixed top-0 start-0">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <a href="#" class="fw-bold text-white text-decoration-none fs-5">GIE Dashboard</a>
                    <button class="btn btn-sm text-secondary border-0">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                </div>
                <ul class="nav flex-column mt-2">
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-bar-chart"></i> Monitoramento
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-tools"></i> Equipamentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-wifi"></i> Sensores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-people"></i> Técnicos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-clipboard-check"></i> Ordens de Serviço
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-journal-text"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-primary bg-primary bg-opacity-10 d-flex align-items-center gap-2 px-3 py-2 border-start border-primary border-3" href="#">
                            <i class="bi bi-box-seam"></i> Estoque
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-person-lines-fill"></i> Usuários
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary d-flex align-items-center gap-2 px-3 py-2" href="#">
                            <i class="bi bi-gear"></i> Configurações
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col offset-2 p-4">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts
</body>
</html>
