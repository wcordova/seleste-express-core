<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * libreria para el manejo de usuarios, roles y seciones
 */
class Usuarios {

    function __construct() {
        $this->ci = & get_instance();
        $this->ci->load->library('session');
    }
    
    
    /**
     * [crearSession description]
     * @param  [type] $nombre  [nombre completo del usuario]
     * @param  [type] $email   [correo electronico usuario]
     * @param  [type] $usuario [id de usuario]
     * @param  [type] $rol     [id de rol]
     * @return [type]          [description]
     */
	public function crearSession($nombre, $email, $usuario, $rol)
	{
        $datos = array(
            'nombre'  		=> $nombre,
            'email'   		=> $email,
            'usuario' 		=> $usuario,
            'user'    		=> $user,
            'rol'			=> $rol,
            'facultad'      => $facultad,
            'session' 		=> true
        );
        
        return $this->ci->session->set_userdata( $datos );        	
	}

    /**
     * elimina la session
     */
    function borrarSession(){
        //borrar sesion
        $datos['session'] = null;
        return $this->ci->session->set_userdata( $datos );
    }
    
    /**
     * funciones para validacion de session
     */
	function hay_usuario()
	{ // valida si hay usuario logiado
    	$login = $this->ci->session->userdata('session');
		if($login){ // si esta logiado
			return true;
		} else {
			redirect('Principal/sesionInvalida');
		}
    }   

    /**
     * funciones para obtener rol de usuario
     */
	function getRolUsuario() { // retorna el rol de el usuario logiado
    	$rol = $this->ci->session->userdata('rol');
		if($rol){ // si esta logiado
			return $rol;
		} else {
			return false;
		}
    }  
    
    /**
     * funciones para validacion de permsos de usuario
     */
	function tienePermisoUsuario($rol) { // retorna el rol de el usuario logiado
    	$rols = $this->ci->session->userdata('rol');
		if($rols == $rol || $rols == 1){ // si tiene permiso o si es admin
			return true;
		} else {
			return false;
		}
    }  

    function hayRecaptcha(){
        // retorna el recaptcha
        $recaptcha = $this->ci->session->userdata('recaptcha');
        if($recaptcha){ // si esta logiado
            return true;
        } else {
            return false;
        }
    }

    function validaSecionRecapcha(){
        $this->ci->load->library('recaptcha');
        $sesRecap = $this->ci->session->userdata('recaptcha');
		if ($sesRecap) {
            if($this->ci->recaptcha->verifyResponse($sesRecap)){
                return true;
            }else{
                $this->borrarrecaptcha();
            }
        }
        return false;
    }

    function renderRecapcha(){
        $this->ci->load->library('recaptcha');
        return $this->ci->recaptcha->render();
    }

	function crearSeccionRecapcha($recaptcha){
        if(!$recaptcha)
            $recaptcha = $this->ci->input->post('g-recaptcha-response');
            
        if($recaptcha){
            $this->ci->load->library('recaptcha');
            $response = $this->ci->recaptcha->verifyResponse($recaptcha);
            
            if ($response['success']) {
                // No eres un robot, continuamos con guardado de secion
                $datos['recaptcha'] = $recaptcha;
                $this->ci->session->set_userdata( $datos );   
                return true;
            } else {
                return $response['error_codes'];
            }
        }
    }

    function borrarRecaptcha(){
        //borrar sesion
        $datos['recaptcha'] = null;
        return $this->ci->session->set_userdata( $datos );
    }

	function crearSeccion($data){
        $this->ci->session->set_userdata( $data );   
    }

    
    function haySeccion($dato){
        $respuesta = $this->ci->session->userdata($dato);
        if($respuesta){ // si hay data
            return true;
        } else {
            return false;
        }
    }

}
