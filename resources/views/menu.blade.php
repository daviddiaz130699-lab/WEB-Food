@extends('layouts.app')

@section('title', 'Menú')

@section('content')
<div class="text-center mb-5">
    <h1 style="color:#e74c3c;">🍽️ Nuestro Menú</h1>
    <p style="color:#aaa;">Descubre nuestros platos preparados a las brasas</p>
</div>

<h2 id="carnes" class="mb-4" style="color:#e74c3c; border-bottom: 1px solid #c0392b; padding-bottom:10px;">🥩 Carnes</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1594041680534-e8c8cdebd659?w=400&q=80" alt="Churrasco">
            <div class="menu-card-body"><h4>Churrasco</h4><p>Delicioso churrasco a la brasa con chimichurri</p><span class="badge bg-danger fs-6">$35.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=400&q=80" alt="Costillas BBQ">
            <div class="menu-card-body"><h4>Costillas BBQ</h4><p>Costillas ahumadas con salsa BBQ de la casa</p><span class="badge bg-danger fs-6">$42.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?w=400&q=80" alt="Lomo Fino">
            <div class="menu-card-body"><h4>Lomo Fino</h4><p>Lomo fino a la parrilla con salsa de hongos</p><span class="badge bg-danger fs-6">$48.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1529694157872-4e0c0f3b238b?w=400&q=80" alt="Entraña">
            <div class="menu-card-body"><h4>Entraña</h4><p>Entraña jugosa a las brasas con papas rústicas</p><span class="badge bg-danger fs-6">$38.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1546964124-0cce460f38ef?w=400&q=80" alt="Picaña">
            <div class="menu-card-body"><h4>Picaña</h4><p>Corte brasileño con sal gruesa y especias</p><span class="badge bg-danger fs-6">$52.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80" alt="Chorizo">
            <div class="menu-card-body"><h4>Chorizo Artesanal</h4><p>Chorizo de res hecho en casa a la parrilla</p><span class="badge bg-danger fs-6">$18.000</span></div>
        </div>
    </div>
</div>

<h2 id="pollos" class="mb-4" style="color:#e74c3c; border-bottom: 1px solid #c0392b; padding-bottom:10px;">🍗 Pollos</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1610057099431-d73a1c9d2f2f?w=400&q=80" alt="Pollo a la Brasa">
            <div class="menu-card-body"><h4>Pollo a la Brasa</h4><p>Pollo entero marinado y asado a las brasas</p><span class="badge bg-danger fs-6">$28.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400&q=80" alt="Medio Pollo">
            <div class="menu-card-body"><h4>Medio Pollo</h4><p>Medio pollo con papas fritas y ensalada</p><span class="badge bg-danger fs-6">$18.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=400&q=80" alt="Alitas Picantes">
            <div class="menu-card-body"><h4>Alitas Picantes</h4><p>Alitas con salsa picante y miel</p><span class="badge bg-danger fs-6">$22.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=400&q=80" alt="Pechuga">
            <div class="menu-card-body"><h4>Pechuga a la Brasa</h4><p>Pechuga jugosa con hierbas y limón</p><span class="badge bg-danger fs-6">$20.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1562967914-608f82629710?w=400&q=80" alt="Muslitos BBQ">
            <div class="menu-card-body"><h4>Muslitos BBQ</h4><p>Muslitos bañados en salsa BBQ ahumada</p><span class="badge bg-danger fs-6">$24.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1567620832903-9fc6debc209f?w=400&q=80" alt="Combo Alitas">
            <div class="menu-card-body"><h4>Combo Alitas x10</h4><p>10 alitas mixtas con 3 salsas a elección</p><span class="badge bg-danger fs-6">$32.000</span></div>
        </div>
    </div>
</div>

<h2 class="mb-4" style="color:#e74c3c; border-bottom: 1px solid #c0392b; padding-bottom:10px;">🌽 Combos Especiales</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&q=80" alt="Bandeja Mixta">
            <div class="menu-card-body"><h4>Bandeja Mixta</h4><p>Carne, pollo y chorizo con acompañantes</p><span class="badge bg-danger fs-6">$45.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&q=80" alt="Combo Familiar">
            <div class="menu-card-body"><h4>Combo Familiar</h4><p>Pollo entero + 2 carnes + 4 acompañantes</p><span class="badge bg-danger fs-6">$85.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1476224203421-9ac39bcb3327?w=400&q=80" alt="Combo Pareja">
            <div class="menu-card-body"><h4>Combo Pareja</h4><p>2 carnes + 1 pollo + 2 bebidas + postre</p><span class="badge bg-danger fs-6">$65.000</span></div>
        </div>
    </div>
</div>

<h2 id="bebidas" class="mb-4" style="color:#e74c3c; border-bottom: 1px solid #c0392b; padding-bottom:10px;">🥤 Bebidas</h2>
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1608270586620-248524c67de9?w=400&q=80" alt="Cerveza">
            <div class="menu-card-body"><h4>Cerveza Artesanal</h4><p>Fría y refrescante, perfecta con la brasa</p><span class="badge bg-danger fs-6">$8.000</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400&q=80" alt="Limonada">
            <div class="menu-card-body"><h4>Limonada Natural</h4><p>Limonada de cereza o tradicional</p><span class="badge bg-danger fs-6">$6.000</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=400&q=80" alt="Jugo">
            <div class="menu-card-body"><h4>Jugo Natural</h4><p>Mango, maracuyá, mora o lulo</p><span class="badge bg-danger fs-6">$5.000</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="menu-card">
           <img src="https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=400&q=80" alt="Agua">
            <div class="menu-card-body"><h4>Agua con Gas</h4><p>Agua mineral con o sin gas</p><span class="badge bg-danger fs-6">$3.000</span></div>
        </div>
    </div>
</div>

<h2 class="mb-4" style="color:#e74c3c; border-bottom: 1px solid #c0392b; padding-bottom:10px;">🍮 Postres</h2>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400&q=80" alt="Flan">
            <div class="menu-card-body"><h4>Flan de Caramelo</h4><p>Flan casero con caramelo y crema</p><span class="badge bg-danger fs-6">$7.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400&q=80" alt="Brownie">
            <div class="menu-card-body"><h4>Brownie con Helado</h4><p>Brownie caliente con helado de vainilla</p><span class="badge bg-danger fs-6">$9.000</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="menu-card">
            <img src="https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400&q=80" alt="Cheesecake">
            <div class="menu-card-body"><h4>Cheesecake de Frutas</h4><p>Cheesecake con frutas rojas de temporada</p><span class="badge bg-danger fs-6">$10.000</span></div>
        </div>
    </div>
</div>

<div class="text-center mt-3">
    <a href="{{ route('contacto') }}" class="btn btn-danger btn-lg">📬 Hacer un pedido</a>
</div>
@endsection