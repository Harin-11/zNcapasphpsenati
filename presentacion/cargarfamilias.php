
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Módulo de familias</h1>
        <hr>
        <a href="guardarFamilia.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Familia.php';
            require_once '../interfaces/IFamilia.php';
            require_once '../logica/LFamilia.php';
            $log=new LFamilia();
            $familias= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($familias as $fam){
                ?>
                <tr>
                    <td><?=$fam->getIdFamilia()?></td>
                    <td><?=$fam->getNombre()?></td>
                    <td><?=$fam->getDescripcion()?></td>
                    <td><a href="modificarfamilia.php">Modificar</a></td>
                    <td><a href="borrarfamilia.php?idfam=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php 
                    } 
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>





