@extends('legal._pagina', [
    'titulo' => 'Términos y condiciones',
    'resumen' => 'Condiciones de compra en El Porvenir Beauty Center: productos, precios, pagos, envíos y privacidad.',
    'url' => route('legal.terminos'),
])

@section('texto')
    <p>Al comprar en nuestra tienda en línea, o por nuestras redes sociales, aceptas estas condiciones.</p>

    <h2>1. Productos originales y calidad</h2>
    <p>Vendemos productos <strong>100% originales</strong>. Los entregamos en su empaque y revisados antes de salir de la tienda.
        Los resultados de un cosmético pueden variar según cada persona. Lee la etiqueta y las indicaciones del fabricante, y
        si tienes alergias o piel sensible haz una prueba en una zona pequeña antes de usarlo.</p>

    <h2>2. Fotos y descripciones</h2>
    <p>Las fotos y descripciones son de referencia. El fabricante puede cambiar el diseño del empaque o la presentación sin
        previo aviso, y los colores pueden verse distintos según tu pantalla.</p>

    <h2>3. Precios</h2>
    <ul>
        <li>Los precios están en quetzales (Q.) y no incluyen el envío.</li>
        <li>Pueden cambiar sin previo aviso. Se respeta el precio que tenía el producto cuando confirmaste tu pedido.</li>
        <li>Las ofertas son válidas mientras estén publicadas o hasta agotar existencias.</li>
        <li>Si un precio se publica con un error evidente, te avisaremos antes de enviar para que decidas si mantienes o cancelas el pedido.
            Si ya habías pagado y cancelas, te devolvemos el dinero.</li>
    </ul>

    <h2>4. Pedidos y existencias</h2>
    <p>Los pedidos de la página web quedan pendientes hasta que los confirmamos. Si un producto ya no está disponible, te lo
        informaremos para cambiarlo, quitarlo o cancelar el pedido. Podemos rechazar pedidos con datos falsos o incompletos.</p>

    <h2>5. Formas de pago</h2>
    <p>Puedes pagar por adelantado o <strong>contra entrega</strong>. En pago contra entrega debes tener el monto completo
        (productos más envío) al recibir el paquete, ten en cuenta que el pago se realiza en efectivo y este tiene un recargo
        por el servicio de la paqueteria.</p>

    <h2>6. Envíos</h2>
    <ul>
        <li>Enviamos a toda Guatemala. El costo lo paga el cliente; la tarifa actual es de
            <strong>Q. {{ number_format(\App\Models\TarifaEnvio::costoVigente(), 2) }}</strong> y se muestra antes de confirmar.</li>
        <li>El tiempo de entrega depende del destino y de la empresa de transporte.</li>
        <li>Revisa que tu nombre, teléfono y dirección estén correctos. Si el paquete regresa por datos equivocados o porque
            no se recibió, el nuevo envío corre por tu cuenta.</li>
        <li>Al recibir, revisa que el paquete venga en buen estado.</li>
    </ul>

    <h2>7. Cambios y devoluciones</h2>
    <p>Consulta nuestra <a href="{{ route('legal.devoluciones') }}">Política de devoluciones y cambios</a>.</p>

    <h2>8. Privacidad de tus datos</h2>
    <p>Pedimos tu nombre, teléfono y dirección únicamente para preparar, cobrar y entregar tu pedido y para contactarte sobre él.
        Compartimos con la empresa de transporte solo lo necesario para la entrega. No vendemos tus datos. La página usa cookies
        necesarias para que funcione el carrito. Puedes pedirnos que corrijamos o eliminemos tus datos.</p>

@endsection
