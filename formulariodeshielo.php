<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Formulario básico - Deshielo de glaciares</title>
</head>
<body>
  <h1>Formulario de observación</h1>
  <form action="#" method="post" enctype="multipart/form-data">
    
      <label>
        Nombre completo:
        <input type="text" name="nombre" required>
      </label>
      <br><br>
    
    <label>
      Correo electrónico:
      <input type="email" name="email" required>
    </label>
    <br><br>
    
    <label>
      Teléfono:
      <input type="tel" name="telefono">
    </label>
    <br><br>
    
    <label>
      Fecha de observación:
      <input type="date" name="fecha" required>
    </label>
    <br><br>
    
    <label>
      Hora:
      <input type="time" name="hora">
    </label>
    <br><br>
    

    <label>
      Tipo de observación:
      <?php
          $observaciones = array("Retroceso glaciar","Derrumbe","Inundación costera","Otro" );
          echo '<select>';
            foreach ($observaciones as $observacion){
              echo '<option value="'.$observacion.'">'.$observacion.'</option>';
              }
          echo '</select><br>';
      ?>
    </label>
    <br><br>
    
    <label>
      Grado de urgencia:
      <input type="range" name="urgencia" min="0" max="10">
    </label>
    <br><br>
    
    <label>
      Descripción / Observaciones:
      <textarea name="observaciones" rows="4" cols="40"></textarea>
    </label>
    <br><br>
    
    <label>
      Adjuntar foto:
      <input type="file" name="foto" accept="image/*">
    </label>
    <br><br>
    
    <label>
      ¿Permites uso de tus datos para investigación?
      <input type="checkbox" name="consentimiento" value="si">
    </label>
    <br><br>
    
    <button type="submit">Enviar</button>
    <button type="reset">Limpiar</button>
  </form>
</body>
</html>
