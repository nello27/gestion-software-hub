<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use App\Http\Requests\ServiceRequestRequest;

use Illuminate\Support\Facades\Mail;
use App\Mail\ServiceRequestCreated;
use Illuminate\Support\Facades\Auth; // 👈 Importante para el controlador

class ServiceRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = ServiceRequest::with('service')->paginate(10);

        return view('request.Customers.list', ['services' => $services]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequestRequest $request)
    {
        // 1. Obtenemos los datos ya validados por tu Form Request
        $data = $request->validated();
        $data['status'] = 'Pendiente';

        // 2. Evaluamos la autenticación
        if (Auth::check()) {
            $user = Auth::user();
            // Sobrescribimos o forzamos los datos reales del usuario autenticado
            $data['name'] = $user->name;
            $data['email'] = $user->email;
            $data['user_id'] = $user->id;
        } else {
            // Si es un invitado, el user_id debe ser null en la base de datos
            $data['user_id'] = null;
            // Los valores de $data['name'] y $data['email'] se quedan con lo que el invitado escribió
        }

        // 3. Creamos el registro en la base de datos (Recuerda tener 'user_id', 'name', 'email', 'phone', 'service_id', 'message', 'status' en el $fillable de tu modelo ServiceRequest)
        $serviceRequest = ServiceRequest::create($data);
        
        // 4. Enviamos el correo (funciona igual tanto para el mail del usuario como para el del invitado)
        Mail::to($serviceRequest->email)->send(new ServiceRequestCreated($serviceRequest));
        
        // 5. Mensaje de éxito de Laravel
        session()->flash(
            'status',
            'Su solicitud fue enviada. Recibirá un correo de confirmación.'
        );

        return to_route('services.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceRequest $service_Request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceRequest $service_Request)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceRequest $service_Request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceRequest $service_Request)
    {
        //
    }
}
