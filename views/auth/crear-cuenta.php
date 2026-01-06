<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina"> Llena el siguiente formulario para crear una cuenta</p>
<?php
include_once __DIR__ .  "/../templates/alertas.php";
?>
<form class="formulario" method="POST" action="/crear-cuenta">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input
            type="text"
            id="nombre"
            name="nombre"
            value="<?php echo s($usuario->nombre); ?>"
            placeholder="Tu Nombre" />
    </div>
    <div class="campo">
        <label for="nombre">Apellido</label>
        <input
            type="text"
            id="apellido"
            name="apellido"
            value="<?php echo s($usuario->apellido); ?>"
            placeholder="Tu Apellido" />
    </div>
    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input
            type="tel"
            id="telefono"
            name="telefono"
            value="<?php echo s($usuario->telefono); ?>"
            placeholder="Tu Teléfono" />
    </div>
    <div class="campo">
        <label for="email">E-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo s($usuario->email); ?>"
            placeholder="Tu E-mail" />
    </div>
    <div class="campo">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Tu Password" />
    </div>
    <input type="submit" value="Crea Cuenta" class="boton">
</form>


<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/olvide">¿Olvidaste tu password?</a>
</div>