@extends('legal._pagina', [
    'titulo' => 'Política de devoluciones y cambios',
    'resumen' => 'Cambios y devoluciones solo de productos sellados, dentro de los 3 días después de recibirlos.',
    'url' => route('legal.devoluciones'),
])

@section('texto')
    <h2>1. Plazo</h2>
    <p>Tienes <strong>3 días calendario</strong>, contados desde que recibes tu producto, para solicitar un cambio o una devolución.</p>

    <h2>2. Condiciones</h2>
    <ul>
        <li>El producto debe estar <strong>sellado</strong>, sin abrir y sin usar.</li>
        <li>Debe venir en su empaque original, completo y en buen estado.</li>
        <li>Debes presentar tu número de pedido o comprobante de compra.</li>
    </ul>

    <h2>3. No se aceptan cambios ni devoluciones de</h2>
    <ul>
        <li>Productos usados, abiertos o con el sello roto.</li>
        <li>Productos dañados por mal uso o mala conservación después de la entrega.</li>
        <li>Solicitudes hechas después del plazo de 3 días.</li>
    </ul>

    <h2>4. Costo del envío</h2>
    <p>El envío de los cambios y devoluciones <strong>corre por parte del cliente</strong>, tanto para hacernos llegar el producto
        como para recibir el nuevo. El envío del pedido original no se reembolsa.</p>

    <h2>5. Si el error fue nuestro</h2>
    <p>Si recibiste un producto distinto al que pediste, vencido o dañado, avísanos dentro de los mismos 3 días con fotos del
        producto y del paquete. En ese caso lo reponemos o devolvemos tu dinero, y el envío corre por nuestra cuenta.</p>

    <h2>6. Cómo solicitarlo</h2>
    <ol>
        <li>Escríbenos por WhatsApp con tu número de pedido, el motivo y fotos del producto.</li>
        <li>Espera nuestra confirmación antes de enviarlo.</li>
        <li>Envíalo bien protegido o llévalo a nuestra tienda en Puerto Barrios.</li>
        <li>Lo revisamos al recibirlo y te informamos el resultado.</li>
    </ol>

    <h2>7. Cambios y reembolsos</h2>
    <ul>
        <li>El cambio puede ser por el mismo producto u otro, según existencias. Si cuesta más, pagas la diferencia; si cuesta menos,
            te devolvemos la diferencia.</li>
        <li>El reembolso se hace después de revisar el producto, por el medio que acordemos contigo.</li>
    </ul>
@endsection
