<?php
require_once __DIR__ . '/autoload.php';

use Biblioteca\Classes\Biblioteca;
use Biblioteca\Classes\Llibre;
use Biblioteca\Classes\Revista;
use Biblioteca\Classes\DVD;
use Biblioteca\Classes\Usuari;
use Biblioteca\Interfaces\Reservable;

session_start();

if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = new Biblioteca("Biblioteca Municipal");
    
    // Datos de prueba
    $_SESSION['biblioteca']->afegirMaterial(new Llibre(1, "1984", "George Orwell", 1949, 328));
    $_SESSION['biblioteca']->afegirMaterial(new Llibre(2, "El Quijote", "Miguel de Cervantes", 1605, 863));
    $_SESSION['biblioteca']->afegirMaterial(new Revista(3, "National Geographic", "Varios", 2023, 150));
    $_SESSION['biblioteca']->afegirMaterial(new DVD(4, "Matrix", "Hermanas Wachowski", 1999, 136));
    
    try {
        $_SESSION['biblioteca']->afegirUsuari(new Usuari("Alice", "alice@email.com"));
        $_SESSION['biblioteca']->afegirUsuari(new Usuari("Bob", "bob@email.com"));
    } catch (Exception $e) {
        error_log("Error: " . $e->getMessage());
    }
}

$biblioteca = $_SESSION['biblioteca'];
$page = $_GET['page'] ?? 'inici';
$type = $_GET['type'] ?? null;
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;
$material_id = $_GET['material_id'] ?? null;
$usuari_id = $_GET['usuari_id'] ?? null;

$msg = $_GET['msg'] ?? null;
$error = $_GET['error'] ?? null;

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if ($page === 'prestec' && $material_id && $usuari_id) {
        try {
            $usuari = $biblioteca->cercarUsuariPerId((int)$usuari_id);
            if ($usuari && $biblioteca->prestarMaterial((int)$material_id, $usuari->getNom())) {
                header('Location: index.php?page=prestecs&msg=Préstec+realitzat+correctament');
                exit;
            }
        } catch(Exception $e) {
            $error = $e->getMessage();
        }
    }
    
    if ($page === 'retorn' && $material_id) {
        if ($biblioteca->retornarMaterial((int)$material_id)) {
            header('Location: index.php?page=prestecs&msg=Material+retornat+correctament');
            exit;
        }
    }
    
    if ($page === 'reserva' && $material_id && $usuari_id) {
        if ($biblioteca->crearReserva((int)$material_id, (int)$usuari_id)) {
            header('Location: index.php?page=prestecs&msg=Reserva+realitzada+correctament');
            exit;
        }
    }
    
    if (isset($_GET['cancel_reserva'])) {
        $material = $biblioteca->cercarPerId((int)$_GET['cancel_reserva']);
        if ($material && $material instanceof Reservable && $material->cancelarReserva()) {
            header('Location: index.php?page=prestecs&msg=Reserva+cancel·lada+correctament');
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['nou_nom'], $_POST['nou_email'])) {
        try {
            $nouUsuari = new Usuari(trim($_POST['nou_nom']), trim($_POST['nou_email']));
            $biblioteca->afegirUsuari($nouUsuari);
            header('Location: index.php?page=usuaris&msg=Usuari+creat+correctament');
            exit;
        } catch(Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Municipal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial; background: #f5f5f5; }
        .navbar { background: #2c3e50; padding: 15px; display: flex; gap: 10px; flex-wrap: wrap; }
        .navbar a { color: white; text-decoration: none; padding: 10px 15px; background: #3498db; border-radius: 5px; }
        .navbar a:hover { background: #2980b9; }
        .container { padding: 20px; max-width: 1200px; margin: 0 auto; }
        .content { background: white; padding: 20px; border-radius: 10px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #3498db; color: white; }
        tr:hover { background: #f8f9fa; }
        .button { padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .button:hover { background: #2980b9; }
        .button-success { background: #27ae60; }
        .button-danger { background: #e74c3c; }
        .button-warning { background: #f39c12; }
        .msg { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 0.8em; color: white; }
        .badge-success { background: #27ae60; }
        .badge-danger { background: #e74c3c; }
        .badge-info { background: #3498db; }
        .badge-warning { background: #f39c12; }
        .form-group { margin: 10px 0; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; max-width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .section { margin: 30px 0; }
        .section h3 { border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 15px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-card { background: #3498db; color: white; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-card h4 { margin: 0 0 10px 0; font-size: 0.9em; }
        .stat-card .number { font-size: 2em; font-weight: bold; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">🏠 Inici</a>
        <a href="index.php?page=materials">📚 Materials</a>
        <a href="index.php?page=usuaris">👥 Usuaris</a>
        <a href="index.php?page=prestecs">🔄 Préstecs & Reserves</a>
        <a href="index.php?page=estadistiques">📊 Estadístiques</a>
        <a href="index.php?page=auditoria">📝 Auditoria</a>
    </nav>
    
    <div class="container">
        <div class="content">
            <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <?php
            switch($page) {
                case 'inici':
                    mostrarInici($biblioteca);
                    break;
                case 'materials':
                    mostrarMaterials($biblioteca, $type, $id);
                    break;
                case 'usuaris':
                    mostrarUsuaris($biblioteca);
                    break;
                case 'usuari':
                    mostrarUsuari($biblioteca, $id, $action);
                    break;
                case 'prestecs':
                    mostrarPrestecsIReserves($biblioteca);
                    break;
                case 'estadistiques':
                    mostrarEstadistiques($biblioteca);
                    break;
                case 'auditoria':
                    mostrarAuditoria($biblioteca);
                    break;
                default:
                    mostrarInici($biblioteca);
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
function mostrarInici(Biblioteca $biblioteca) {
    $stats = $biblioteca->obtenirEstadistiques();
    echo "<h1>🏠 Dashboard - Biblioteca Municipal</h1>";
    
    // Estadísticas en grid
    echo "<div class='stats-grid'>";
    echo "<div class='stat-card'><h4>📚 Total Materials</h4><div class='number'>{$stats['total']}</div></div>";
    echo "<div class='stat-card'><h4>✅ Disponibles</h4><div class='number'>{$stats['disponibles']}</div></div>";
    echo "<div class='stat-card'><h4>🔄 Prestats</h4><div class='number'>{$stats['prestats']}</div></div>";
    echo "<div class='stat-card'><h4>👥 Usuaris</h4><div class='number'>{$stats['total_usuaris']}</div></div>";
    echo "</div>";
    
    // Últimos materiales
    $materials = array_slice(array_reverse($biblioteca->getMaterials()), 0, 5);
    if ($materials) {
        echo "<div class='section'>";
        echo "<h3>📚 Últims Materials Afegits</h3>";
        echo "<table><tr><th>Títol</th><th>Autor</th><th>Tipus</th><th>Estat</th><th>Accions</th></tr>";
        foreach ($materials as $m) {
            $estat = $m->isDisponible() ? '<span class="badge badge-success">Disponible</span>' : '<span class="badge badge-danger">Prestat</span>';
            echo "<tr>
                <td><strong>" . htmlspecialchars($m->getTitol()) . "</strong></td>
                <td>" . htmlspecialchars($m->getAutor()) . "</td>
                <td><span class='badge badge-info'>{$m->getTipus()}</span></td>
                <td>$estat</td>
                <td><a href='?page=materials&id={$m->getId()}' class='button'>Veure</a></td>
            </tr>";
        }
        echo "</table>";
        echo "</div>";
    }
}

function mostrarMaterials(Biblioteca $biblioteca, ?string $type, ?string $id) {
    if ($id) {
        $material = $biblioteca->cercarPerId((int)$id);
        if ($material) {
            echo "<h2>📚 " . htmlspecialchars($material->getTitol()) . "</h2>";
            echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;'>";
            echo "<p><strong>ID:</strong> {$material->getId()}</p>";
            echo "<p><strong>Autor:</strong> " . htmlspecialchars($material->getAutor()) . "</p>";
            echo "<p><strong>Any Publicació:</strong> {$material->getAnyPublicacio()}</p>";
            echo "<p><strong>Tipus:</strong> <span class='badge badge-info'>{$material->getTipus()}</span></p>";
            echo "<p><strong>Estat:</strong> " . ($material->isDisponible() ? 
                '<span class="badge badge-success">✅ Disponible</span>' : 
                '<span class="badge badge-danger">🔄 Prestat</span>') . "</p>";
            
            // Información específica del tipo
            if ($material instanceof Llibre) {
                echo "<p><strong>Pàgines:</strong> {$material->getNumeroPagines()}</p>";
            } elseif ($material instanceof Revista) {
                echo "<p><strong>Número Edició:</strong> {$material->getNumeroEdicio()}</p>";
            } elseif ($material instanceof DVD) {
                echo "<p><strong>Duració:</strong> {$material->getDuracioFormatada()}</p>";
            }
            
            // Información de reserva
            if ($material instanceof Reservable) {
                echo "<p><strong>Reserva:</strong> " . ($material->estaReservat() ? 
                    '<span class="badge badge-warning">📋 Reservat per: ' . htmlspecialchars($material->getUsuariReserva()) . '</span>' : 
                    '<span class="badge badge-success">✅ Disponible per reservar</span>') . "</p>";
            }
            echo "</div>";

            // Acciones
            if ($material->isDisponible()) {
                echo "<h4>📥 Realitzar Préstec</h4>";
                echo "<form method='get' style='margin-bottom: 20px;'>
                    <input type='hidden' name='page' value='prestec'>
                    <input type='hidden' name='material_id' value='{$material->getId()}'>
                    <div class='form-group'>
                        <label>Seleccionar Usuari:</label>
                        <select name='usuari_id' required>
                            <option value=''>-- Triar usuari --</option>";
                foreach($biblioteca->getUsuaris() as $usuari) {
                    echo "<option value='{$usuari->getId()}'>" . htmlspecialchars($usuari->getNom()) . " ({$usuari->__get('email')})</option>";
                }
                echo "</select>
                    </div>
                    <button type='submit' class='button button-success'>📥 Prestar Material</button>
                </form>";
                
                if ($material instanceof Reservable && !$material->estaReservat()) {
                    echo "<h4>📋 Fer Reserva</h4>";
                    echo "<form method='get'>
                        <input type='hidden' name='page' value='reserva'>
                        <input type='hidden' name='material_id' value='{$material->getId()}'>
                        <div class='form-group'>
                            <label>Seleccionar Usuari:</label>
                            <select name='usuari_id' required>
                                <option value=''>-- Triar usuari --</option>";
                    foreach($biblioteca->getUsuaris() as $usuari) {
                        echo "<option value='{$usuari->getId()}'>" . htmlspecialchars($usuari->getNom()) . " ({$usuari->__get('email')})</option>";
                    }
                    echo "</select>
                        </div>
                        <button type='submit' class='button button-warning'>📋 Reservar Material</button>
                    </form>";
                }
            } else {
                echo "<div style='text-align: center; margin: 20px 0;'>
                    <a href='?page=retorn&material_id={$material->getId()}' class='button button-danger'>↩️ Retornar Material</a>
                </div>";
            }

            // Historial de auditoría
            echo "<h4>📝 Historial d'Accions</h4>";
            $historial = $material->obtenirHistorial();
            if ($historial) {
                echo "<table><tr><th>Data/Hora</th><th>Acció</th><th>Detalls</th></tr>";
                foreach ($historial as $registre) {
                    echo "<tr>
                        <td>{$registre['timestamp']}</td>
                        <td>{$registre['accio']}</td>
                        <td>{$registre['detalls']}</td>
                    </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No hi ha historial d'accions per aquest material.</p>";
            }
        } else {
            echo "<p class='error'>❌ Material no trobat</p>";
        }
    } else {
        echo "<h2>📚 Llistat de Materials</h2>";
        
        // Filtros
        echo "<div style='margin-bottom: 20px;'>
            <a href='?page=materials' class='button'>Tots</a>
            <a href='?page=materials&type=Llibre' class='button'>📗 Llibres</a>
            <a href='?page=materials&type=Revista' class='button'>📰 Revistes</a>
            <a href='?page=materials&type=DVD' class='button'>📀 DVDs</a>
        </div>";
        
        $materials = $biblioteca->getMaterials();
        if ($type) {
            $materials = array_filter($materials, function($m) use ($type) {
                return $m->getTipus() === $type;
            });
        }
        
        if ($materials) {
            echo "<table><tr><th>Títol</th><th>Autor</th><th>Any</th><th>Tipus</th><th>Estat</th><th>Accions</th></tr>";
            foreach ($materials as $m) {
                $estat = $m->isDisponible() ? 
                    '<span class="badge badge-success">Disponible</span>' : 
                    '<span class="badge badge-danger">Prestat</span>';
                
                $tipusBadge = match($m->getTipus()) {
                    'Llibre' => 'badge-info',
                    'Revista' => 'badge-warning', 
                    'DVD' => 'badge-success',
                    default => 'badge-info'
                };
                
                echo "<tr>
                    <td><strong><a href='?page=materials&id={$m->getId()}' style='color: #2c3e50; text-decoration: none;'>" . htmlspecialchars($m->getTitol()) . "</a></strong></td>
                    <td>" . htmlspecialchars($m->getAutor()) . "</td>
                    <td>{$m->getAnyPublicacio()}</td>
                    <td><span class='badge $tipusBadge'>{$m->getTipus()}</span></td>
                    <td>$estat</td>
                    <td>
                        <a href='?page=materials&id={$m->getId()}' class='button'>👀 Veure</a>
                        " . ($m->isDisponible() ? 
                            "<a href='?page=prestec&material_id={$m->getId()}&usuari_id=1' class='button button-success'>📥 Prestar</a>" : 
                            "<a href='?page=retorn&material_id={$m->getId()}' class='button button-danger'>↩️ Retornar</a>") . "
                    </td>
                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No hi ha materials" . ($type ? " del tipus '$type'" : "") . " al sistema.</p>";
        }
    }
}

function mostrarUsuaris(Biblioteca $biblioteca) {
    echo "<h2>👥 Gestió d'Usuaris</h2>";
    
    // Formulario para crear usuario
    echo "<div class='section'>";
    echo "<h3>➕ Afegir Nou Usuari</h3>";
    echo "<form method='post'>
        <div class='form-group'>
            <label>Nom complet:</label>
            <input type='text' name='nou_nom' placeholder='Introdueix el nom' required>
        </div>
        <div class='form-group'>
            <label>Adreça email:</label>
            <input type='email' name='nou_email' placeholder='exemple@email.com' required>
        </div>
        <button type='submit' class='button button-success'>✅ Crear Usuari</button>
    </form>";
    echo "</div>";
    
    // Lista de usuarios
    echo "<div class='section'>";
    echo "<h3>📋 Llistat d'Usuaris</h3>";
    $usuaris = $biblioteca->getUsuaris();
    if ($usuaris) {
        echo "<table><tr><th>ID</th><th>Nom</th><th>Email</th><th>Data Registre</th><th>Préstecs Actius</th><th>Accions</th></tr>";
        foreach ($usuaris as $u) {
            $prestecs = $u->getNumeroMaterialsPrestat();
            $badgeClass = $prestecs > 0 ? 'badge-warning' : 'badge-success';
            $badgeText = $prestecs > 0 ? "$prestecs préstecs" : "Cap préstec";
            
            echo "<tr>
                <td>{$u->getId()}</td>
                <td><strong><a href='?page=usuari&id={$u->getId()}' style='color: #2c3e50; text-decoration: none;'>" . htmlspecialchars($u->getNom()) . "</a></strong></td>
                <td>" . htmlspecialchars($u->__get('email')) . "</td>
                <td>{$u->__get('dataRegistre')->format('d/m/Y')}</td>
                <td><span class='badge $badgeClass'>$badgeText</span></td>
                <td>
                    <a href='?page=usuari&id={$u->getId()}' class='button'>👀 Perfil</a>
                    <a href='?page=usuari&id={$u->getId()}&action=prestecs' class='button button-warning'>📚 Préstecs</a>
                </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hi ha usuaris registrats al sistema.</p>";
    }
    echo "</div>";
}

function mostrarUsuari(Biblioteca $biblioteca, ?string $id, ?string $action) {
    $usuari = $biblioteca->cercarUsuariPerId((int)$id);
    if ($usuari) {
        echo "<h2>👤 Perfil d'Usuari: " . htmlspecialchars($usuari->getNom()) . "</h2>";
        
        // Información del usuario
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;'>";
        echo "<p><strong>🆔 ID:</strong> {$usuari->getId()}</p>";
        echo "<p><strong>📧 Email:</strong> " . htmlspecialchars($usuari->__get('email')) . "</p>";
        echo "<p><strong>📅 Data de Registre:</strong> {$usuari->__get('dataRegistre')->format('d/m/Y H:i:s')}</p>";
        echo "<p><strong>📚 Préstecs Actius:</strong> <span class='badge badge-info'>{$usuari->getNumeroMaterialsPrestat()}</span></p>";
        echo "</div>";
        
        // Navegación
        echo "<div style='margin: 20px 0;'>
            <a href='?page=usuari&id=$id' class='button'>📊 Resum</a>
            <a href='?page=usuari&id=$id&action=prestecs' class='button button-warning'>📚 Préstecs Actius</a>
        </div>";
        
        if ($action === 'prestecs') {
            echo "<div class='section'>";
            echo "<h3>📚 Materials en Préstec</h3>";
            $prestecs = $usuari->getMaterialsPrestat();
            if ($prestecs) {
                echo "<table><tr><th>Material</th><th>Autor</th><th>Tipus</th><th>Data Préstec</th><th>Accions</th></tr>";
                foreach ($prestecs as $m) {
                    echo "<tr>
                        <td><strong>" . htmlspecialchars($m->getTitol()) . "</strong></td>
                        <td>" . htmlspecialchars($m->getAutor()) . "</td>
                        <td><span class='badge badge-info'>{$m->getTipus()}</span></td>
                        <td>---</td>
                        <td><a href='?page=retorn&material_id={$m->getId()}' class='button button-danger'>↩️ Retornar</a></td>
                    </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>L'usuari no té cap material en préstec actualment.</p>";
            }
            echo "</div>";
        } else {
            // Vista por defecto - Resumen
            echo "<div class='section'>";
            echo "<h3>📊 Activitat Recent</h3>";
            echo "<p>Informació d'activitat de l'usuari es mostrarà aquí.</p>";
            echo "</div>";
        }
    } else {
        echo "<p class='error'>❌ Usuari no trobat</p>";
    }
}

function mostrarPrestecsIReserves(Biblioteca $biblioteca) {
    echo "<h1>🔄 Gestió de Préstecs i Reserves</h1>";
    
    // SECCIÓN DE PRÉSTECS ACTIVOS
    echo "<div class='section'>";
    echo "<h3>📚 Préstecs Actius</h3>";
    $prestecs = $biblioteca->getPrestecsActius();
    if ($prestecs) {
        echo "<table><tr><th>Material</th><th>Usuari</th><th>Data Préstec</th><th>Estat</th><th>Accions</th></tr>";
        foreach ($prestecs as $p) {
            try {
                $m = $p->getMaterial();
                $u = $p->getUsuari();
                $dataPrestec = $p->getDataPrestec()->format('d/m/Y');
                
                // Calcular días pendientes si el método existe
                $diesInfo = '';
                if (method_exists($p, 'getDiesPendents')) {
                    $diesPendents = $p->getDiesPendents();
                    $diesInfo = $diesPendents >= 0 ? 
                        "<span class='badge badge-success'>$diesPendents dies</span>" : 
                        "<span class='badge badge-danger'>" . abs($diesPendents) . " dies retard</span>";
                }
                
                echo "<tr>
                    <td><strong>" . htmlspecialchars($m->getTitol()) . "</strong><br><small>" . htmlspecialchars($m->getAutor()) . "</small></td>
                    <td><a href='?page=usuari&id={$u->getId()}'>" . htmlspecialchars($u->getNom()) . "</a></td>
                    <td>$dataPrestec</td>
                    <td>$diesInfo</td>
                    <td><a href='?page=retorn&material_id={$m->getId()}' class='button button-danger'>↩️ Retornar</a></td>
                </tr>";
            } catch (Exception $e) {
                continue;
            }
        }
        echo "</table>";
    } else {
        echo "<p>No hi ha préstecs actius al sistema.</p>";
    }
    echo "</div>";
    
    // SECCIÓN DE RESERVAS ACTIVAS
    echo "<div class='section'>";
    echo "<h3>📋 Reserves Actives</h3>";
    $reserves = $biblioteca->getReservesActives();
    if ($reserves) {
        echo "<table><tr><th>Material</th><th>Usuari</th><th>Tipus</th><th>Estat Material</th><th>Accions</th></tr>";
        foreach ($reserves as $r) {
            try {
                $m = $r['material'];
                $usuariReserva = $r['usuari'] ?? 'Usuari desconegut';
                $estatMaterial = $m->isDisponible() ? 
                    '<span class="badge badge-success">Disponible</span>' : 
                    '<span class="badge badge-danger">Prestat</span>';
                
                echo "<tr>
                    <td><strong>" . htmlspecialchars($m->getTitol()) . "</strong><br><small>" . htmlspecialchars($m->getAutor()) . "</small></td>
                    <td>" . htmlspecialchars($usuariReserva) . "</td>
                    <td><span class='badge badge-info'>{$m->getTipus()}</span></td>
                    <td>$estatMaterial</td>
                    <td>
                        <a href='?cancel_reserva={$m->getId()}' class='button button-danger'>❌ Cancel·lar</a>";
                
                if ($m->isDisponible()) {
                    echo " <a href='?page=prestec&material_id={$m->getId()}&usuari_id=1' class='button button-success'>📥 Prestar</a>";
                }
                
                echo "</td>
                </tr>";
            } catch (Exception $e) {
                continue;
            }
        }
        echo "</table>";
    } else {
        echo "<p>No hi ha reserves actives.</p>";
    }
    echo "</div>";
}

function mostrarEstadistiques(Biblioteca $biblioteca) {
    $stats = $biblioteca->obtenirEstadistiques();
    echo "<h1>📊 Estadístiques del Sistema</h1>";
    
    echo "<div class='stats-grid'>";
    echo "<div class='stat-card'><h4>📚 Total Materials</h4><div class='number'>{$stats['total']}</div></div>";
    echo "<div class='stat-card'><h4>✅ Disponibles</h4><div class='number'>{$stats['disponibles']}</div></div>";
    echo "<div class='stat-card'><h4>🔄 Prestats</h4><div class='number'>{$stats['prestats']}</div></div>";
    echo "<div class='stat-card'><h4>👥 Usuaris</h4><div class='number'>{$stats['total_usuaris']}</div></div>";
    echo "<div class='stat-card'><h4>📋 Préstecs Actius</h4><div class='number'>{$stats['prestecs_actius']}</div></div>";
    echo "</div>";
    
    if (isset($stats['perTipus'])) {
        echo "<div class='section'>";
        echo "<h3>📈 Distribució per Tipus de Material</h3>";
        foreach ($stats['perTipus'] as $tipus => $count) {
            $percent = $stats['total'] > 0 ? round(($count / $stats['total']) * 100, 1) : 0;
            echo "<p><strong>$tipus:</strong> $count materials ($percent%)</p>";
        }
        echo "</div>";
    }
}

function mostrarAuditoria(Biblioteca $biblioteca) {
    echo "<h1>📝 Auditoria del Sistema</h1>";
    echo "<p>Registre de totes les accions realitzades al sistema.</p>";
    
    $teHistorial = false;
    foreach ($biblioteca->getMaterials() as $material) {
        $historial = $material->obtenirHistorial();
        if ($historial) {
            $teHistorial = true;
            echo "<div class='section'>";
            echo "<h3>📖 " . htmlspecialchars($material->getTitol()) . " (ID: {$material->getId()})</h3>";
            echo "<table><tr><th>Data/Hora</th><th>Acció</th><th>Detalls</th></tr>";
            foreach ($historial as $registre) {
                echo "<tr>
                    <td>{$registre['timestamp']}</td>
                    <td><span class='badge badge-info'>{$registre['accio']}</span></td>
                    <td>{$registre['detalls']}</td>
                </tr>";
            }
            echo "</table>";
            echo "</div>";
        }
    }
    
    if (!$teHistorial) {
        echo "<p>No hi ha registres d'auditoria disponibles.</p>";
    }
}