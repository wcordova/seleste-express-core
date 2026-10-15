<?php

namespace Config;

use App\Libraries\BanguatTipoCambio;
use App\Libraries\PasswordHasher;
use App\Models\ApiTokenModel;
use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;
use App\Models\PaisModel;
use App\Models\TipoCambioModel;
use App\Models\UserModel;
use App\Services\ApiContext;
use App\Services\ApiTokenService;
use App\Services\AuthService;
use App\Services\ClienteService;
use App\Services\EmbarqueService;
use App\Services\OrdenEstadoService;
use App\Services\OrdenPdfService;
use App\Services\OrdenService;
use App\Services\TipoCambioService;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */
    public static function banguat(bool $getShared = true): BanguatTipoCambio
    {
        if ($getShared) {
            return static::getSharedInstance('banguat');
        }

        if (ENVIRONMENT === 'testing') {
            return new BanguatTipoCambio(static function () {
                return null;
            });
        }

        return new BanguatTipoCambio();
    }

    public static function tipoCambio(bool $getShared = true): TipoCambioService
    {
        if ($getShared) {
            return static::getSharedInstance('tipoCambio');
        }

        return new TipoCambioService(model(TipoCambioModel::class), static::banguat());
    }

    public static function auth(bool $getShared = true): AuthService
    {
        if ($getShared) {
            return static::getSharedInstance('auth');
        }

        return new AuthService(model(UserModel::class), new PasswordHasher());
    }

    public static function apiContext(bool $getShared = true): ApiContext
    {
        if ($getShared) {
            return static::getSharedInstance('apiContext');
        }

        return new ApiContext();
    }

    public static function apiTokens(bool $getShared = true): ApiTokenService
    {
        if ($getShared) {
            return static::getSharedInstance('apiTokens');
        }

        return new ApiTokenService(model(ApiTokenModel::class), model(UserModel::class), static::apiContext());
    }

    public static function clientes(bool $getShared = true): ClienteService
    {
        if ($getShared) {
            return static::getSharedInstance('clientes');
        }

        return new ClienteService(model(ClienteModel::class), model(PaisModel::class), model(CiudadModel::class));
    }

    public static function embarques(bool $getShared = true): EmbarqueService
    {
        if ($getShared) {
            return static::getSharedInstance('embarques');
        }

        return new EmbarqueService(model(EmbarqueModel::class));
    }

    public static function ordenes(bool $getShared = true): OrdenService
    {
        if ($getShared) {
            return static::getSharedInstance('ordenes');
        }

        return new OrdenService(
            model(OrdenModel::class),
            model(ClienteModel::class),
            model(CiudadModel::class),
            model(EmbarqueModel::class),
            static::tipoCambio(false),
            static::ordenEstado(false),
        );
    }

    public static function ordenEstado(bool $getShared = true): OrdenEstadoService
    {
        if ($getShared) {
            return static::getSharedInstance('ordenEstado');
        }

        return new OrdenEstadoService(model(OrdenModel::class));
    }

    public static function ordenPdf(bool $getShared = true): OrdenPdfService
    {
        if ($getShared) {
            return static::getSharedInstance('ordenPdf');
        }

        return new OrdenPdfService(model(OrdenModel::class), model(ClienteModel::class));
    }
}
