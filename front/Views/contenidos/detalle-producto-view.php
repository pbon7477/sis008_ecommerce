<?php
require_once('./front/Controllers/ProductosController.php');
$ProductoController = new ProductosController();
$producto = $ProductoController->getProducto();


if ($producto === null) {
  echo "<script>window.location='" . SERVER_URL . "index.php?view=productos';</script>";
}


?>

<div class="row">
  <div class="col-md-12">
    <div class="header-section">
      <div>
        <h5><i class="fa fa-cube sub-icon-blue mr-2"></i>Detalle de producto</h5>
        <p>Detalle y características</p>
      </div>

    </div>
  </div>
</div>


<!-- Default box -->
<div class="card card-solid">
  <div class="card-body">
    <div class="row">

      <div class="col-12 col-sm-6">


        <div class="col-12 border text-center p-4 rounded">
          <img src="<?= SERVER_URL; ?>admin/app/Views/assets/images_productos/<?= $producto['imagen']; ?>" class="product-image" style="width:50%;" alt="Product Image">
        </div>

        <!--  
        <div class="col-12 product-image-thumbs">
                <div class="product-image-thumb active"><img src="../../dist/img/prod-1.jpg" alt="Product Image"></div>
                <div class="product-image-thumb" ><img src="../../dist/img/prod-2.jpg" alt="Product Image"></div>
                <div class="product-image-thumb" ><img src="../../dist/img/prod-3.jpg" alt="Product Image"></div>
                <div class="product-image-thumb" ><img src="../../dist/img/prod-4.jpg" alt="Product Image"></div>
                <div class="product-image-thumb" ><img src="../../dist/img/prod-5.jpg" alt="Product Image"></div>
        </div>
        -->

      </div>


      <div class="col-12 mt-2 col-sm-6 mt-sm-0 ">
        <h4 class=" "><?= ucwords($producto['nombre']); ?></h4>
        <p><?= $producto['descripcion']; ?>.</p>

        <hr>




        <div class="border bg-light py-2 px-3 mt-4">
          <h2 class="mb-0">Precio:
            $<?= number_format($producto['precio_venta'], '0', '', '.'); ?>
          </h2>
          <div class="text-left" id="res_suma_cantidad"></div>

        </div>


        <style>
          .input-cantidad {
            width: 80px;
            height: 50px;
            margin: 0px 5px 0px 5px;
            text-align: center;
            box-sizing: border-box;
            font-size: 25px;
            border: 1px solid #9999;
            border-radius: 4px;

            -moz-appearance: textfield;
            appearance: textfield;

          }

          .input-cantidad::-webkit-inner-spin-button,
          .input-cantidad::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
          }

          .btn-mas,
          .btn-menos {
            width: 50px;
          }

          /** estilo para el icono de la alerta  */
          .icono-sin-fondo {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
          }
        </style>


        <div class="row">
          <div class="col-12 mt-3 ">
            <label for="cantidad_producto">Cantidad:</label>
            <div class="d-flex">
              <button class="btn btn-outline-dark btn-menos" id="btn-menos"><i class="fa fa-minus"></i></button>
              <input type="number" class=" input-cantidad" name="cantidad_producto" id="cantidad_producto" value="1" min="1" required>
              <button class="btn btn-outline-dark btn-mas" id="btn-mas"><i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>

        <br>

        <div class="row">
          <div class="col-12">

            <div class="d-flex">

              <button class="btn bg-green" id="btnAgregarAlCarrito"
                data-id="<?php echo $producto['id']; ?>"
                data-nombre="<?= $producto['nombre']; ?>"
                data-imagen="<?= $producto['imagen']; ?>"
                data-precio-venta="<?= $producto['precio_venta']; ?>">
                <i class="fas fa-cart-plus fa-lg mr-2"></i>
                Agregar al carrito
              </button>

              <button class="btn btn-outline-dark  ml-2 d-none" id="btnQuitarDelCarrito"><i class="fa fa-trash mr-2"></i>Quitar del carrito</button>

            </div>

          </div>
        </div>


        <div class="row">

          <div class="col-12 mt-5 text-left">
            <button class="btn btn-outline-dark " id="btn-ir-a-productos"><i class="fa fa-arrow-circle-left mr-1"></i> ir a productos</button>
            <button class="btn btn-outline-dark " id="btn-ir-al-carrito"><i class="fa fa-shopping-cart mr-1"></i> ir al carrito</button>
          </div>


        </div>






      </div>
    </div>
    <div class="row mt-4">
      <nav class="w-100">
        <div class="nav nav-tabs" id="product-tab" role="tablist">
          <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Descripción</a>
          <a class="nav-item nav-link" id="product-commentarios-tab" data-toggle="tab" href="#product-commentarios" role="tab" aria-controls="product-comments" aria-selected="false">Comentarios</a>
          <a class="nav-item nav-link" id="product-rating-tab" data-toggle="tab" href="#product-rating" role="tab" aria-controls="product-rating" aria-selected="false">Valoración</a>
        </div>
      </nav>
      <div class="tab-content p-3" id="nav-tabContent">
        <div class="tab-pane fade show active" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab">
          <?= $producto['descripcion']; ?>
        </div>
        <div class="tab-pane fade" id="product-commentarios" role="tabpanel" aria-labelledby="product-commentarios-tab">Comentarios...</div>


        <div class="tab-pane fade" id="product-rating" role="tabpanel" aria-labelledby="product-rating-tab">Valoración...</div>
      </div>
    </div>
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->

<script>
  let existe = false;
  let cantidad_producto = document.querySelector('#cantidad_producto');
  let btnAgregarAlCarrito = document.querySelector('#btnAgregarAlCarrito');
  let btnQuitarDelCarrito = document.querySelector('#btnQuitarDelCarrito');
  let id = "<?= $producto['id']; ?>";










  function check_in_carrito() {



    fetch('./front/ajax/Carrito_ajax.php', {
        method: 'POST',
        headers: {
          'content-Type': 'application/json'
        },
        body: JSON.stringify({
          id: id,
          action: 'check-in-carrito'
        })

      })
      .then(res => res.json())
      .then(res => {

        if (res.status == 'success') {
          console.log(res);
          if (res.existe == true) {
            cantidad_producto.value = res.cantidad;
            btnAgregarAlCarrito.classList.add('bg-green');
            btnAgregarAlCarrito.style.pointerEvents = "none";
            btnAgregarAlCarrito.style.opacity = 1;
            btnAgregarAlCarrito.disabled = true;

            btnAgregarAlCarrito.innerHTML = `<i class="fas fa-check mr-2"></i> Agregado`;

            btnQuitarDelCarrito.classList.remove('d-none');

            calcular_cantidad_a_agregar(res.cantidad);

          } else {
            btnQuitarDelCarrito.classList.add('d-none');
          }


        } else {

          console.log(res.message);

        }
      })
  }




  //btns actualizar cantidad 
  let btn_mas = document.querySelector('#btn-mas');
  let btn_menos = document.querySelector('#btn-menos');

  btn_mas.addEventListener('click', () => {

    let nueva_cantidad = (parseInt(cantidad_producto.value));
    nueva_cantidad++;
    cantidad_producto.value = nueva_cantidad;
    actualizar_cantidad(nueva_cantidad);

  })

  btn_menos.addEventListener('click', () => {
    let nueva_cantidad = (parseInt(cantidad_producto.value)) || 1;
    if (nueva_cantidad > 1) {
      nueva_cantidad--;
    }
    cantidad_producto.value = nueva_cantidad;
    actualizar_cantidad(nueva_cantidad);

  })


  //Evento para cuando ingrese manualmente
  cantidad_producto.addEventListener('change', (e) => {
    normalizar_cantidad(e.target.value);
    actualizar_cantidad(e.target.value);
    calcular_cantidad_a_agregar(e.target.value);


  })

  cantidad_producto.addEventListener('keyup', (e) => {
    normalizar_cantidad(e.target.value);
    actualizar_cantidad(e.target.value);
    calcular_cantidad_a_agregar(e.target.value);


  })


  //actualizar cantidad

  function actualizar_cantidad(cantidad) {

    let nueva_cantidad = cantidad;

    fetch('./front/ajax/Carrito_ajax.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          action: 'actualizar-cantidad',
          nueva_cantidad: nueva_cantidad,
          id: id
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.carrito_empty === false) {
          console.log(res)
        } else {
          console.log(res)
          calcular_cantidad_a_agregar(nueva_cantidad);

        }
      })



  }






  check_in_carrito();



  //btn-ir-a-productos
  const btn_ir_a_productos = document.querySelector('#btn-ir-a-productos');
  const btn_ir_al_carrito = document.querySelector('#btn-ir-al-carrito');

  btn_ir_a_productos.addEventListener('click', () => {
    window.location.href = 'index.php?view=productos';
  });

  btn_ir_al_carrito.addEventListener('click', () => {
    window.location.href = 'index.php?view=carrito';
  });





  //calcular cantidad a agragar

  function calcular_cantidad_a_agregar(cantidad) {
    console.log(cantidad);

    let precio = parseFloat(`<?= $producto['precio_venta']; ?>`);
    console.log({
      cantidad: cantidad,
      precio: (precio * cantidad)
    });
    document.querySelector('#res_suma_cantidad').innerHTML = `<p>${cantidad} unidades por $${(precio*cantidad).toLocaleString('es-CL')}</p>`;

  }




  //normalizar siempre a 1
  function normalizar_cantidad(current) {
    if (current < 1) {
      cantidad_producto.value = 1;
    }
  }



  //accion quitar producto del carrito
  btnQuitarDelCarrito.addEventListener('click', (e) => {
    e.preventDefault();

    Swal.fire({
        title: 'Quitar producto',
        text: '¿Seguro desea quitar este producto del carrito?',
        icon: 'info',
        iconHtml: '<i class="fas fa-cart-arrow-down"></i>',
        customClass: {
          icon: 'icono-sin-fondo'
        },
        showCancelButton: true,
        confirmButtonText: 'Si, quitar el producto',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#222',
        cancelButtonColor: ''
      })
      .then((result) => {
        if (result.isConfirmed) {

          let id = `<?= $producto['id']; ?>`;

          fetch('<?= SERVER_URL; ?>front/ajax/Carrito_ajax.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({
                id: id,
                action: 'borrar-producto'
              })

            })
            .then(res => res.json())
            .then(res => {
              console.log(res);
              window.location.reload();
            })

        } else {
          console.log('Cancelar');
        }
      })

  });
</script>