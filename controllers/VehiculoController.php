<?php
require_once __DIR__ . '/../models/Vehiculo.php';

class VehiculoController {
    private $vehiculoModel;
    
    public function __construct() {
        $this->vehiculoModel = new Vehiculo();
    }
    
    public function index() {
        $busqueda = $_GET['buscar'] ?? '';
        if ($busqueda) {
            $vehiculos = $this->vehiculoModel->search($_SESSION['user_id'], $busqueda);
        } else {
            $vehiculos = $this->vehiculoModel->getAllByUser($_SESSION['user_id']);
        }
        include __DIR__ . '/../views/vehiculos/index.php';
    }
    
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $marca = $_POST['marca'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $año = $_POST['año'] ?? '';
            
            if ($this->vehiculoModel->create($_SESSION['user_id'], $marca, $modelo, $año)) {
                header("Location: index.php?c=vehiculos&accion=index&mensaje=creado");
                exit();
            } else {
                $error = "Error al crear vehículo";
                include __DIR__ . '/../views/vehiculos/crear.php';
            }
        } else {
            include __DIR__ . '/../views/vehiculos/crear.php';
        }
    }
    
    public function editar() {
        $id = $_GET['id'] ?? 0;
        $vehiculo = $this->vehiculoModel->getById($id, $_SESSION['user_id']);
        
        if (!$vehiculo) {
            header("Location: index.php?c=vehiculos&accion=index");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $marca = $_POST['marca'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $año = $_POST['año'] ?? '';
            
            if ($this->vehiculoModel->update($id, $_SESSION['user_id'], $marca, $modelo, $año)) {
                header("Location: index.php?c=vehiculos&accion=index&mensaje=actualizado");
                exit();
            } else {
                $error = "Error al actualizar vehículo";
                include __DIR__ . '/../views/vehiculos/editar.php';
            }
        } else {
            include __DIR__ . '/../views/vehiculos/editar.php';
        }
    }
    
    public function eliminar() {
        $id = $_GET['id'] ?? 0;
        $this->vehiculoModel->delete($id, $_SESSION['user_id']);
        header("Location: index.php?c=vehiculos&accion=index&mensaje=eliminado");
        exit();
    }
}
?>