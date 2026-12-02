<?php

declare(strict_types=1);

$company = (string) config('company_name');
$nif = (string) config('company_nif');
$address = (string) config('company_address');
$email = (string) config('contact_email');
$phone = (string) config('company_phone');

return [
    'aviso-legal' => [
        'title' => 'Aviso legal',
        'description' => 'Información legal sobre el titular de por500euros.com.',
        'updated' => 'Diciembre de 2026',
        'blocks' => [
            ['h2' => 'Titular del sitio'],
            ['p' => 'En cumplimiento de la Ley 34/2002 de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que este sitio web es titularidad de ' . $company . ', con NIF ' . $nif . ' y domicilio en ' . $address . '.'],
            ['p' => 'Correo electrónico de contacto: ' . $email . ($phone !== '' ? '. Teléfono: ' . $phone : '') . '.'],
            ['h2' => 'Objeto'],
            ['p' => 'por500euros.com es una tienda online de objetos de diseño y artículos seleccionados. El acceso al sitio atribuye la condición de usuario e implica la aceptación de las presentes condiciones.'],
            ['h2' => 'Propiedad intelectual e industrial'],
            ['p' => 'Los contenidos de este sitio (textos, fotografías, diseño, logotipos y código) están protegidos por derechos de propiedad intelectual e industrial. Queda prohibida su reproducción o distribución sin autorización expresa, salvo para uso personal y no comercial.'],
            ['h2' => 'Responsabilidad'],
            ['p' => 'El titular no se hace responsable del mal uso del sitio ni de las interrupciones técnicas ajenas a su control. La información sobre productos y precios se actualiza de forma continua, aunque pueden producirse errores puntuales; en tal caso se informará al cliente antes de confirmar el pedido.'],
            ['h2' => 'Enlaces externos'],
            ['p' => 'El sitio puede incluir enlaces a terceros. El titular no controla ni asume responsabilidad sobre sus contenidos o políticas.'],
            ['h2' => 'Legislación aplicable'],
            ['p' => 'Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someterán a los juzgados y tribunales que correspondan conforme a la normativa de consumidores y usuarios.'],
        ],
    ],

    'privacidad' => [
        'title' => 'Política de privacidad',
        'description' => 'Cómo tratamos tus datos personales en por500euros.com.',
        'updated' => 'Diciembre de 2026',
        'blocks' => [
            ['h2' => 'Responsable del tratamiento'],
            ['p' => $company . ' · NIF ' . $nif . ' · ' . $address . ' · ' . $email . '.'],
            ['h2' => 'Qué datos tratamos'],
            ['ul' => [
                'Datos de pedido: nombre, email, teléfono, dirección de entrega y datos de facturación.',
                'Datos de contacto: los que nos facilitas al escribirnos o suscribirte a la newsletter.',
                'Datos técnicos: dirección IP y datos de sesión necesarios para la seguridad y el funcionamiento del sitio.',
            ]],
            ['h2' => 'Para qué los usamos'],
            ['ul' => [
                'Gestionar tus pedidos, cobros, envíos y devoluciones (ejecución de un contrato).',
                'Responder a tus consultas (interés legítimo y consentimiento).',
                'Enviarte novedades si te has suscrito (consentimiento, revocable en cualquier momento).',
                'Cumplir obligaciones legales, como la facturación (obligación legal).',
            ]],
            ['h2' => 'Cuánto tiempo los conservamos'],
            ['p' => 'Los datos de pedidos se conservan mientras exista relación comercial y, después, durante los plazos legales de facturación (hasta 6 años). Los mensajes de contacto se conservan el tiempo necesario para atenderlos. Puedes darte de baja de la newsletter en cualquier momento.'],
            ['h2' => 'Quién puede acceder a tus datos'],
            ['p' => 'No vendemos tus datos. Para prestar el servicio contamos con proveedores que actúan como encargados del tratamiento: el proveedor de hosting (IONOS), la agencia de transporte y, en su caso, la pasarela de pago o el banco. Todos ellos están sujetos a contratos de confidencialidad y protegidos por el RGPD.'],
            ['h2' => 'Tus derechos'],
            ['p' => 'Puedes ejercer los derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a ' . $email . ' e indicando el derecho que deseas ejercer. También puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).'],
            ['h2' => 'Seguridad'],
            ['p' => 'Aplicamos medidas técnicas y organizativas razonables para proteger tus datos, incluida la transmisión cifrada (HTTPS) y el acceso restringido al panel de gestión.'],
        ],
    ],

    'cookies' => [
        'title' => 'Política de cookies',
        'description' => 'Este sitio solo utiliza cookies técnicas y almacenamiento local necesario.',
        'updated' => 'Diciembre de 2026',
        'blocks' => [
            ['h2' => 'Qué usamos'],
            ['p' => 'por500euros.com no utiliza cookies publicitarias ni de seguimiento de terceros. Únicamente empleamos tecnologías estrictamente necesarias para que la tienda funcione:'],
            ['ul' => [
                'Cookie de sesión (por500_sid): mantiene tu carrito, tu sesión y la seguridad de los formularios.',
                'Almacenamiento local (localStorage): recuerda tu preferencia de tema claro u oscuro y que ya has visto el aviso de cookies.',
            ]],
            ['h2' => 'Base legal'],
            ['p' => 'Las cookies técnicas están exentas de consentimiento porque son imprescindibles para prestar el servicio que solicitas. El aviso que ves al entrar es informativo.'],
            ['h2' => 'Cómo desactivarlas'],
            ['p' => 'Puedes eliminar o bloquear las cookies desde la configuración de tu navegador. Ten en cuenta que, si bloqueas la cookie de sesión, el carrito y el proceso de compra dejarán de funcionar.'],
            ['h2' => 'Cambios'],
            ['p' => 'Si en el futuro incorporamos herramientas de analítica o publicidad, actualizaremos esta política y solicitaremos tu consentimiento previo.'],
        ],
    ],

    'envios-devoluciones' => [
        'title' => 'Envíos y devoluciones',
        'description' => 'Envío gratuito en 24/48 h y 30 días para devoluciones.',
        'updated' => 'Diciembre de 2026',
        'blocks' => [
            ['h2' => 'Envío'],
            ['ul' => [
                'Envío gratuito en España peninsular.',
                'Entrega en 24/48 h laborables desde la confirmación del pago.',
                'Baleares: 3/5 días laborables. Canarias, Ceuta y Melilla: consúltanos antes de comprar.',
                'Todos los pedidos se envían con seguimiento y embalaje protector.',
            ]],
            ['h2' => 'Devoluciones'],
            ['p' => 'Tienes 30 días desde la recepción para devolver tu pedido, aunque la ley solo obliga a 14. El producto debe estar sin usar, en perfecto estado y con su embalaje y accesorios originales.'],
            ['p' => 'Escríbenos a ' . $email . ' con tu número de pedido y te indicaremos cómo proceder. El reembolso se realiza por el mismo medio de pago en un plazo máximo de 14 días desde la recepción de la devolución. Los gastos de devolución corren por cuenta del cliente, salvo producto defectuoso o error nuestro.'],
            ['h2' => 'Productos defectuosos'],
            ['p' => 'Si recibes un producto dañado o incorrecto, contáctanos en las primeras 48 h adjuntando fotos. Nos hacemos cargo de la recogida y del envío de reemplazo sin coste.'],
            ['h2' => 'Garantía'],
            ['p' => 'Todos los productos cuentan con la garantía legal de 3 años prevista en la normativa española de consumo. La garantía cubre defectos de fabricación, no el desgaste por uso indebido.'],
        ],
    ],

    'condiciones' => [
        'title' => 'Condiciones de venta',
        'description' => 'Condiciones generales de contratación de por500euros.com.',
        'updated' => 'Diciembre de 2026',
        'blocks' => [
            ['h2' => 'Precios'],
            ['p' => 'Todos los precios se muestran en euros e incluyen el IVA vigente. El precio de cada pieza es de 500 €, salvo que se indique otra cosa en la ficha del producto. El envío es gratuito en España peninsular.'],
            ['h2' => 'Proceso de compra'],
            ['p' => 'Añade la pieza al carrito, completa tus datos de envío y elige el método de pago. Antes de confirmar el pedido podrás revisar el resumen y los importes. La confirmación se formaliza al pulsar «Confirmar pedido» y recibirás un número de pedido.'],
            ['h2' => 'Métodos de pago'],
            ['ul' => [
                'Transferencia bancaria: recibirás los datos al finalizar el pedido. Preparamos el envío al confirmarse el abono.',
                'Contra reembolso: pago en el momento de la entrega. Disponible en España peninsular.',
            ]],
            ['h2' => 'Disponibilidad'],
            ['p' => 'La colección es limitada. Si un producto se agota después de realizar el pedido, te avisaremos y te ofreceremos un reembolso completo o una alternativa.'],
            ['h2' => 'Desistimiento'],
            ['p' => 'Como consumidor tienes derecho a desistir en 14 días naturales desde la recepción. En por500euros ampliamos ese plazo a 30 días. Consulta la página de envíos y devoluciones para el procedimiento.'],
            ['h2' => 'Resolución de conflictos'],
            ['p' => 'Puedes acudir a la plataforma europea de resolución de litigios en línea: ec.europa.eu/consumers/odr. También puedes escribirnos antes a ' . $email . '; intentaremos resolver cualquier incidencia de forma directa.'],
            ['h2' => 'Datos del vendedor'],
            ['p' => $company . ' · NIF ' . $nif . ' · ' . $address . ' · ' . $email . '.'],
        ],
    ],
];
