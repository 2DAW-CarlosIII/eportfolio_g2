<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Group;
use ReflectionClass;
use ReflectionProperty;
use Tests\TestCase;

/**
 * Issue "Los repositorios del ePortfolio" (5.8). Es voluntario: cada integrante pasa su tabla a un repositorio.
 *
 * Cada integrante ejecuta solo los tests de su tabla, con su grupo:
 *   php artisan test --filter=RA5_8_RepositoriosTest --group=evidencias
 *   php artisan test --filter=RA5_8_RepositoriosTest --group=familias-profesionales
 *   php artisan test --filter=RA5_8_RepositoriosTest --group=ciclos-formativos
 *   php artisan test --filter=RA5_8_RepositoriosTest --group=modulos-formativos
 *
 * Los tests de una tabla que sigue con su array de 5.5, o que ya lee de la base de datos (6.2), se saltan:
 * salen como "skipped", no como fallos.
 *
 * Vive en la rama RA5_8, que parte del final del Bloque 5 y no se fusiona en main: no toca nada del Bloque 6.
 *
 * La corrección automática del repositorio del grupo no ejecuta este test, porque no es uno de los oficiales:
 * en el pull request se ejecutan los de 5.2 a 5.7, que deben seguir pasando.
 */
class RA5_8_RepositoriosTest extends TestCase
{
    // Igual que los tests de los demás issues: desde 6.2, los datos están en la base de datos.
    use RefreshDatabase;

    private const CONTROLADORES = 'App\\Http\\Controllers\\';

    private const DOMINIO = 'App\\Dominio\\';

    private const REPOSITORIOS = 'App\\Repositorios\\';

    private const MODELOS = 'App\\Models\\';

    /** El controlador de cada tabla, la propiedad con su repositorio (la que tenía el array en 5.5) y su clase del dominio. */
    private const TABLAS = [
        'evidencias' => ['EvidenciaController', 'evidencias', 'Evidencia'],
        'familias-profesionales' => ['FamiliaProfesionalController', 'familiasProfesionales', 'FamiliaProfesional'],
        'ciclos-formativos' => ['CicloFormativoController', 'ciclosFormativos', 'CicloFormativo'],
        'modulos-formativos' => ['ModuloFormativoController', 'modulosFormativos', 'ModuloFormativo'],
    ];

    // Datos válidos de cada tabla, con los campos en el orden del constructor. Ninguno está en los datos de 5.5.

    private const EVIDENCIA = [
        'estudiante_id' => 1,
        'tarea_id' => 1,
        'url' => 'https://example.com/evidencias/58',
        'descripcion' => 'Repositorios del ePortfolio',
        'estado_validacion' => 'pendiente',
    ];

    private const FAMILIA = [
        'codigo' => 'DEP',
        'nombre' => 'DEPORTES Y OCIO',
        'descripcion' => 'Familia profesional de prueba',
    ];

    private const CICLO = [
        'codigo_familia' => 'IFC',
        'grado' => 'superior',
        'codigo' => 'REPO3',
        'nombre' => 'Técnico Superior en Repositorios de Prueba',
        'descripcion' => 'Ciclo formativo de prueba',
    ];

    private const MODULO = [
        'codigo_ciclo' => 'DAPW3',
        'nombre' => 'Patrones de Diseño de Prueba',
        'codigo' => '9999',
        'horas_totales' => 120,
        'curso_escolar' => 'SEGUNDO',
        'centro' => 'CIFP Carlos III',
        'descripcion' => 'Módulo formativo de prueba',
    ];

    /** Los campos opcionales de cada tabla: van al final del constructor, con = null. */
    private const OPCIONALES = [
        'evidencias' => [],
        'familias-profesionales' => ['descripcion'],
        'ciclos-formativos' => ['descripcion'],
        'modulos-formativos' => ['curso_escolar', 'centro', 'descripcion'],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        // Desde 5.7, el alta y la edición exigen sesión: los tests entran como un usuario identificado.
        $this->actingAs(new User(['name' => 'Ana López', 'email' => 'ana.lopez@eportfolio.test']));
        // Las vistas usan @vite: el test no necesita los estilos compilados.
        $this->withoutVite();
    }

    /** El nombre completo de la interfaz del repositorio de una tabla. */
    private function interfaz(string $recurso): string
    {
        return self::REPOSITORIOS . self::TABLAS[$recurso][2] . 'Repository';
    }

    /** El nombre completo de una de sus implementaciones: Array o Json. */
    private function implementacion(string $recurso, string $tipo): string
    {
        return self::REPOSITORIOS . $tipo . self::TABLAS[$recurso][2] . 'Repository';
    }

    /** El nombre completo de la clase del dominio de una tabla. */
    private function dominio(string $recurso): string
    {
        return self::DOMINIO . self::TABLAS[$recurso][2];
    }

    /** El constructor del controlador de la tabla recibe la interfaz de su repositorio. */
    private function recibeLaInterfaz(string $recurso): bool
    {
        $constructor = (new ReflectionClass(self::CONTROLADORES . self::TABLAS[$recurso][0]))->getConstructor();
        $tipos = array_map(fn ($parametro) => ltrim((string) $parametro->getType(), '?'), $constructor?->getParameters() ?? []);

        return in_array($this->interfaz($recurso), $tipos, true);
    }

    /**
     * Los tests de una tabla solo se aplican mientras su controlador usa el repositorio. Si sigue con su array de 5.5
     * (nadie ha hecho el issue con esa tabla) o ya lee de la base de datos (6.2), se saltan.
     */
    private function soloConRepositorio(string $recurso): void
    {
        [$nombre, $propiedad, $clase] = self::TABLAS[$recurso];
        $controlador = self::CONTROLADORES . $nombre;

        if (property_exists($controlador, $propiedad)) {
            $reflexion = new ReflectionProperty($controlador, $propiedad);
            if ((string) $reflexion->getType() === 'array' || ($reflexion->hasDefaultValue() && is_array($reflexion->getDefaultValue()))) {
                $this->markTestSkipped("{$nombre} sigue con su array de 5.5: el issue es voluntario, y nadie lo ha hecho con {$recurso}.");
            }

            return;
        }

        // Desde 6.2, existe el modelo, y el controlador ya no tiene la propiedad: lee de la base de datos.
        if ($this->recibeLaInterfaz($recurso) && ! class_exists(self::MODELOS . $clase)) {
            $this->fail("La propiedad del repositorio en {$nombre} debe llamarse \${$propiedad}, como el array de 5.5: los tests de los issues anteriores la buscan por ese nombre.");
        }

        $this->markTestSkipped("{$nombre} no usa el repositorio: sigue con su array de 5.5 o, desde 6.2, lee de la base de datos.");
    }

    /** El objeto existe y tiene esos valores en sus campos. */
    private function assertCampos(array $campos, ?object $objeto, string $mensaje): void
    {
        $this->assertNotNull($objeto, $mensaje);
        foreach ($campos as $campo => $valor) {
            $this->assertEquals($valor, $objeto->{$campo} ?? null, "{$mensaje} Revisa el campo {$campo}.");
        }
    }

    /** La clase del dominio: en app/Dominio, final, con los campos de la tabla como propiedades public readonly del constructor. */
    private function comprobarDominio(string $recurso, array $datos): void
    {
        $this->soloConRepositorio($recurso);
        $clase = $this->dominio($recurso);
        $nombre = class_basename($clase);

        $this->assertTrue(class_exists($clase), "Crea la clase {$nombre} en app/Dominio/, con el espacio de nombres App\\Dominio.");
        $reflexion = new ReflectionClass($clase);
        $this->assertTrue($reflexion->isFinal(), "La clase {$nombre} debe ser final, como Ciclo y Curriculo en el apartado.");

        $parametros = $reflexion->getConstructor()?->getParameters() ?? [];
        $this->assertSame(
            array_keys($datos),
            array_map(fn ($parametro) => $parametro->getName(), $parametros),
            "El constructor de {$nombre} recibe estos campos, con estos nombres y en este orden, sin el id: " . implode(', ', array_keys($datos)) . '.'
        );

        foreach ($parametros as $parametro) {
            $campo = $parametro->getName();
            $this->assertTrue($parametro->isPromoted(), "{$campo} debe ser una propiedad del constructor: public readonly … \${$campo}.");
            $propiedad = $reflexion->getProperty($campo);
            $this->assertTrue($propiedad->isPublic() && $propiedad->isReadOnly(), "La propiedad {$campo} de {$nombre} debe ser public readonly.");
            if (in_array($campo, self::OPCIONALES[$recurso], true)) {
                $this->assertTrue($parametro->isDefaultValueAvailable() && $parametro->getDefaultValue() === null, "{$campo} es opcional: va al final del constructor, con = null.");
            }
        }
    }

    /** Los valores de la lista cerrada están en una constante de la clase del dominio, y de ella salen la regla y el <select>. */
    private function comprobarListaCerrada(string $recurso, string $constante, array $valores, string $request): void
    {
        $this->soloConRepositorio($recurso);
        $controlador = self::TABLAS[$recurso][0];
        $clase = class_basename($this->dominio($recurso));

        $this->assertTrue(defined($this->dominio($recurso) . "::{$constante}"), "Pon los valores de la lista cerrada en la constante {$clase}::{$constante}.");
        $this->assertSame($valores, array_keys(constant($this->dominio($recurso) . "::{$constante}")), "Las claves de {$clase}::{$constante} son estos valores, en este orden: " . implode(', ', $valores) . '.');

        $regla = (string) @file_get_contents(app_path("Http/Requests/{$request}.php"));
        $this->assertMatchesRegularExpression(
            '/Rule::in\(\s*array_keys\(\s*[\\\\\w]*' . $clase . '::' . $constante . '\s*\)\s*\)/',
            $regla,
            "En {$request}, la regla in sale de la constante: Rule::in(array_keys({$clase}::{$constante}))."
        );

        $codigo = collect(File::allFiles(resource_path('views')))->map(fn ($fichero) => $fichero->getContents())->implode("\n")
            . (string) @file_get_contents(app_path("Http/Controllers/{$controlador}.php"));
        $this->assertStringContainsString("{$clase}::{$constante}", $codigo, "Las opciones del <select> salen de {$clase}::{$constante}: en la vista, o pasada a la vista desde {$controlador}.");
    }

    /** Las evidencias ya tenían su lista cerrada en un enum desde 5.5: se queda ahí, y de él salen la regla y el <select>. */
    private function comprobarEnum(string $recurso, string $enum, array $valores, string $request): void
    {
        $this->soloConRepositorio($recurso);
        $controlador = self::TABLAS[$recurso][0];
        $nombre = class_basename($enum);

        $this->assertTrue(enum_exists($enum), "La lista cerrada sigue en el enum {$enum}, de 5.5.");
        $this->assertSame($valores, array_map(fn ($caso) => $caso->value, $enum::cases()), "Los casos de {$nombre} tienen estos valores, en este orden: " . implode(', ', $valores) . '.');

        $regla = (string) @file_get_contents(app_path("Http/Requests/{$request}.php"));
        $this->assertMatchesRegularExpression(
            '/Rule::enum\(\s*[\\\\\w]*' . $nombre . '::class\s*\)/',
            $regla,
            "En {$request}, la regla sale del enum: Rule::enum({$nombre}::class)."
        );

        $codigo = collect(File::allFiles(resource_path('views')))->map(fn ($fichero) => $fichero->getContents())->implode("\n")
            . (string) @file_get_contents(app_path("Http/Controllers/{$controlador}.php"));
        $this->assertStringContainsString("{$nombre}::cases()", $codigo, "Las opciones del <select> salen de {$nombre}::cases(): en la vista, o pasada a la vista desde {$controlador}.");
    }

    /** La interfaz del repositorio, con sus cuatro métodos, y sus dos implementaciones. */
    private function comprobarInterfaz(string $recurso): void
    {
        $this->soloConRepositorio($recurso);
        $interfaz = $this->interfaz($recurso);
        $nombre = class_basename($interfaz);

        $this->assertTrue(interface_exists($interfaz), "Crea la interfaz {$nombre} en app/Repositorios/, con el espacio de nombres App\\Repositorios.");
        foreach (['todos', 'buscar', 'crear', 'actualizar'] as $metodo) {
            $this->assertTrue(method_exists($interfaz, $metodo), "A la interfaz {$nombre} le falta el método {$metodo}().");
        }

        foreach (['Array', 'Json'] as $tipo) {
            $clase = $this->implementacion($recurso, $tipo);
            $this->assertTrue(class_exists($clase), 'Crea ' . class_basename($clase) . ' en app/Repositorios/.');
            $this->assertContains($interfaz, class_implements($clase), class_basename($clase) . " debe implementar {$nombre}.");
        }
    }

    /**
     * El repositorio de array tiene los datos del array de 5.5, como objetos e indexados por su posición. buscar()
     * encuentra un elemento, crear() lo añade al final y actualizar() lo sustituye.
     */
    private function comprobarRepositorioDeArray(string $recurso, array $esperados, array $nuevo): void
    {
        $this->soloConRepositorio($recurso);
        $clase = $this->implementacion($recurso, 'Array');
        $nombre = class_basename($clase);
        $dominio = $this->dominio($recurso);

        $this->assertTrue(class_exists($clase), "Crea {$nombre} en app/Repositorios/.");
        $repositorio = new $clase();
        $todos = $repositorio->todos();

        $this->assertNotEmpty($todos, "{$nombre} debe tener los datos del array de 5.5.");
        $this->assertSame(range(0, count($todos) - 1), array_keys($todos), 'todos() devuelve los elementos indexados por su id, que es su posición, desde 0.');
        foreach ($todos as $elemento) {
            $this->assertInstanceOf($dominio, $elemento, 'todos() devuelve objetos ' . class_basename($dominio) . ', no arrays.');
        }
        foreach ($esperados as $posicion => $campos) {
            $this->assertCampos($campos, $repositorio->buscar($posicion), "buscar({$posicion}) debe devolver el elemento {$posicion} del array de 5.5.");
        }
        $this->assertNull($repositorio->buscar(9999), 'buscar() devuelve null si el id no existe.');

        $id = $repositorio->crear(new $dominio(...$nuevo));
        $this->assertSame(count($todos), $id, 'crear() añade el elemento al final y devuelve su posición.');
        $this->assertCampos($nuevo, $repositorio->buscar($id), 'Después de crear(), buscar() encuentra el elemento nuevo.');

        $repositorio->actualizar(0, new $dominio(...$nuevo));
        $this->assertCampos($nuevo, $repositorio->buscar(0), 'actualizar() sustituye el elemento que tiene ese id.');
        $this->assertCount(count($todos) + 1, $repositorio->todos(), 'actualizar() no añade elementos.');
    }

    /** El controlador pide la interfaz en su constructor, en la propiedad que tenía el array, y ya no tiene datos propios. */
    private function comprobarControlador(string $recurso): void
    {
        $this->soloConRepositorio($recurso);
        [$nombre, $propiedad, $clase] = self::TABLAS[$recurso];
        $controlador = self::CONTROLADORES . $nombre;
        $interfaz = class_basename($this->interfaz($recurso));

        $this->assertTrue($this->recibeLaInterfaz($recurso), "El constructor de {$nombre} debe recibir la interfaz {$interfaz}.");
        $this->assertSame(
            $this->interfaz($recurso),
            ltrim((string) (new ReflectionProperty($controlador, $propiedad))->getType(), '?'),
            "La propiedad \${$propiedad} de {$nombre} es de tipo {$interfaz}: la interfaz, nunca una implementación."
        );

        foreach ((new ReflectionClass($controlador))->getProperties() as $otra) {
            $conDatos = $otra->hasDefaultValue() && is_array($otra->getDefaultValue()) && $otra->getDefaultValue() !== [];
            $this->assertFalse($conDatos, "Borra el array \${$otra->getName()} de {$nombre}: los datos están en el repositorio.");
        }

        $codigo = (string) file_get_contents((new ReflectionClass($controlador))->getFileName());
        foreach (['Array', 'Json'] as $tipo) {
            $this->assertStringNotContainsString("new {$tipo}{$clase}Repository", $codigo, "{$nombre} no crea el repositorio con new: lo pide en el constructor, y el contenedor se lo entrega.");
        }
    }

    /** El contenedor entrega siempre el mismo repositorio (singleton): durante los tests, el de array; en el resto de entornos, el de JSON. */
    private function comprobarContenedor(string $recurso): void
    {
        $this->soloConRepositorio($recurso);
        $interfaz = $this->interfaz($recurso);
        $nombre = class_basename($interfaz);
        $array = $this->implementacion($recurso, 'Array');
        $json = $this->implementacion($recurso, 'Json');

        $this->assertTrue($this->app->bound($interfaz), "Registra {$nombre} en el método register() de AppServiceProvider.");
        $this->assertInstanceOf($array, app($interfaz), 'En el entorno testing, el contenedor entrega ' . class_basename($array) . ', para que los tests no escriban en el fichero.');
        $this->assertSame(app($interfaz), app($interfaz), "Registra {$nombre} con singleton(), no con bind(): todos deben recibir el mismo repositorio.");

        $proveedor = (string) file_get_contents(app_path('Providers/AppServiceProvider.php'));
        $this->assertStringContainsString("app/{$recurso}.json", $proveedor, "El repositorio JSON guarda en storage_path('app/{$recurso}.json').");

        // Fuera de los tests, el de JSON: se registra de nuevo AppServiceProvider, como si fuera el entorno local.
        $this->app['env'] = 'local';
        try {
            (new AppServiceProvider($this->app))->register();
            $this->app->forgetInstance($interfaz);
            $this->assertInstanceOf($json, app($interfaz), 'Fuera del entorno testing, el contenedor entrega ' . class_basename($json) . '.');
        } finally {
            $this->app['env'] = 'testing';
        }
    }

    /**
     * El repositorio JSON guarda en su fichero: lo que da de alta o sustituye una instancia, lo encuentra otra, como
     * en la petición siguiente. Si el fichero aún no existe, parte de los datos del repositorio de array.
     */
    private function comprobarRepositorioJson(string $recurso, array $nuevo): void
    {
        $this->soloConRepositorio($recurso);
        $clase = $this->implementacion($recurso, 'Json');
        $array = $this->implementacion($recurso, 'Array');
        $nombre = class_basename($clase);
        $dominio = $this->dominio($recurso);
        $this->assertTrue(class_exists($clase), "Crea {$nombre} en app/Repositorios/.");

        // Un fichero temporal: el test no toca el de storage/app.
        $fichero = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "RA5_8_{$recurso}_" . uniqid() . '.json';
        try {
            $iniciales = (new $array())->todos();
            $this->assertEquals($iniciales, (new $clase($fichero))->todos(), "Si el fichero aún no existe, {$nombre} parte de los datos del repositorio de array.");

            $id = (new $clase($fichero))->crear(new $dominio(...$nuevo));
            $this->assertSame(count($iniciales), $id, 'crear() añade el elemento al final y devuelve su posición.');
            $this->assertFileExists($fichero, "{$nombre} debe escribir en el fichero que recibe en el constructor.");
            $this->assertCampos($nuevo, (new $clase($fichero))->buscar($id), 'El alta debe quedar en el fichero: otra instancia del repositorio, como en otra petición, la encuentra.');

            (new $clase($fichero))->actualizar(0, new $dominio(...$nuevo));
            $otra = new $clase($fichero);
            $this->assertCampos($nuevo, $otra->buscar(0), 'El cambio de actualizar() debe quedar en el fichero.');
            $this->assertCount(count($iniciales) + 1, $otra->todos(), 'actualizar() no añade elementos.');
            $this->assertNull($otra->buscar(9999), 'buscar() devuelve null si el id no existe.');

            $this->assertIsArray(json_decode((string) file_get_contents($fichero), true), "El fichero de {$nombre} debe ser JSON.");
        } finally {
            @unlink($fichero);
        }

        $codigo = (string) file_get_contents((new ReflectionClass($clase))->getFileName());
        $this->assertStringContainsString('LOCK_EX', $codigo, "{$nombre} escribe el fichero con LOCK_EX, para que dos peticiones a la vez no se pisen.");
    }

    /** Un alta guarda al final del repositorio solo los datos validados, y las peticiones siguientes la muestran. */
    private function comprobarAlta(string $recurso, array $datos, string $texto): void
    {
        $this->soloConRepositorio($recurso);
        $interfaz = $this->interfaz($recurso);
        $antes = count(app($interfaz)->todos());
        $primero = app($interfaz)->buscar(0);

        // Un campo que no está en las reglas: si store guardara todo lo que llega, sustituiría al elemento 0.
        $respuesta = $this->post("/{$recurso}", [...$datos, 'id' => 0]);
        $this->assertNotSame(500, $respuesta->status(), 'store no debe fallar con un campo que no está en las reglas: guarda solo $request->validated().');
        $respuesta->assertSessionHasNoErrors()->assertRedirect(route("{$recurso}.index"));

        $repositorio = app($interfaz);
        $this->assertCount($antes + 1, $repositorio->todos(), 'store debe dar de alta el elemento con crear().');
        $this->assertCampos($datos, $repositorio->buscar($antes), 'store guarda los datos validados al final del repositorio.');
        $this->assertEquals($primero, $repositorio->buscar(0), 'El campo id que no está en las reglas no se guarda: el elemento 0 no cambia.');

        // El contenedor entrega el mismo repositorio en cada petición del test: el alta sigue ahí.
        $this->get("/{$recurso}")->assertOk()->assertSeeText($texto);
        $this->get("/{$recurso}/show/{$antes}")->assertOk()->assertSeeText($texto);
    }

    /** Una edición sustituye el elemento en el repositorio, y su detalle lo muestra. */
    private function comprobarEdicion(string $recurso, int $id, array $datos, string $texto): void
    {
        $this->soloConRepositorio($recurso);
        $interfaz = $this->interfaz($recurso);
        $antes = count(app($interfaz)->todos());

        $this->put("/{$recurso}/edit/{$id}", $datos)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route("{$recurso}.show", $id));

        $this->assertCampos($datos, app($interfaz)->buscar($id), "update debe sustituir el elemento {$id} con actualizar().");
        $this->assertCount($antes, app($interfaz)->todos(), 'update no añade elementos.');
        $this->get("/{$recurso}/show/{$id}")->assertOk()->assertSeeText($texto);
    }

    // ---------------------------------------------------------------------------------------------
    // Evidencias
    // ---------------------------------------------------------------------------------------------

    #[Group('evidencias')]
    public function test_evidencias_clase_del_dominio(): void
    {
        $this->comprobarDominio('evidencias', self::EVIDENCIA);
    }

    #[Group('evidencias')]
    public function test_evidencias_lista_cerrada(): void
    {
        $this->comprobarEnum('evidencias', 'App\\Enums\\EstadoValidacion', ['pendiente', 'validada', 'rechazada', 'asignada'], 'EvidenciaRequest');
    }

    #[Group('evidencias')]
    public function test_evidencias_interfaz_y_sus_implementaciones(): void
    {
        $this->comprobarInterfaz('evidencias');
    }

    #[Group('evidencias')]
    public function test_evidencias_repositorio_de_array(): void
    {
        $this->comprobarRepositorioDeArray('evidencias', [
            0 => ['url' => 'https://example.com/evidencias/1', 'descripcion' => 'Instalación de Laravel y desarrollo colaborativo con GitHub', 'estado_validacion' => 'validada'],
            4 => ['descripcion' => 'Fichero de configuración propio', 'estado_validacion' => 'rechazada'],
        ], self::EVIDENCIA);
    }

    #[Group('evidencias')]
    public function test_evidencias_el_controlador_pide_la_interfaz(): void
    {
        $this->comprobarControlador('evidencias');
    }

    #[Group('evidencias')]
    public function test_evidencias_el_contenedor_entrega_siempre_el_mismo(): void
    {
        $this->comprobarContenedor('evidencias');
    }

    #[Group('evidencias')]
    public function test_evidencias_repositorio_json(): void
    {
        $this->comprobarRepositorioJson('evidencias', self::EVIDENCIA);
    }

    #[Group('evidencias')]
    public function test_evidencias_el_alta_guarda(): void
    {
        $this->comprobarAlta('evidencias', self::EVIDENCIA, 'Repositorios del ePortfolio');
    }

    #[Group('evidencias')]
    public function test_evidencias_la_edicion_guarda(): void
    {
        $this->comprobarEdicion('evidencias', 1, self::EVIDENCIA, 'Repositorios del ePortfolio');
    }

    // ---------------------------------------------------------------------------------------------
    // Familias profesionales
    // ---------------------------------------------------------------------------------------------

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_clase_del_dominio(): void
    {
        $this->comprobarDominio('familias-profesionales', self::FAMILIA);
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_interfaz_y_sus_implementaciones(): void
    {
        $this->comprobarInterfaz('familias-profesionales');
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_repositorio_de_array(): void
    {
        $this->comprobarRepositorioDeArray('familias-profesionales', [
            0 => ['codigo' => 'ADG', 'nombre' => 'ADMINISTRACIÓN Y GESTIÓN'],
            25 => ['codigo' => 'VIC', 'nombre' => 'VIDRIO Y CERÁMICA'],
        ], self::FAMILIA);
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_el_controlador_pide_la_interfaz(): void
    {
        $this->comprobarControlador('familias-profesionales');
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_el_contenedor_entrega_siempre_el_mismo(): void
    {
        $this->comprobarContenedor('familias-profesionales');
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_repositorio_json(): void
    {
        $this->comprobarRepositorioJson('familias-profesionales', self::FAMILIA);
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_el_alta_guarda(): void
    {
        $this->comprobarAlta('familias-profesionales', self::FAMILIA, 'DEPORTES Y OCIO');
    }

    #[Group('familias-profesionales')]
    public function test_familias_profesionales_la_edicion_guarda(): void
    {
        $this->comprobarEdicion('familias-profesionales', 1, self::FAMILIA, 'DEPORTES Y OCIO');
    }

    // ---------------------------------------------------------------------------------------------
    // Ciclos formativos
    // ---------------------------------------------------------------------------------------------

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_clase_del_dominio(): void
    {
        $this->comprobarDominio('ciclos-formativos', self::CICLO);
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_lista_cerrada(): void
    {
        $this->comprobarListaCerrada('ciclos-formativos', 'GRADOS', ['basico', 'medio', 'superior'], 'CicloFormativoRequest');
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_interfaz_y_sus_implementaciones(): void
    {
        $this->comprobarInterfaz('ciclos-formativos');
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_repositorio_de_array(): void
    {
        $this->comprobarRepositorioDeArray('ciclos-formativos', [
            0 => ['codigo_familia' => 'AFD', 'codigo' => 'ACEC2', 'nombre' => 'Técnico en Actividades Ecuestres'],
        ], self::CICLO);
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_el_controlador_pide_la_interfaz(): void
    {
        $this->comprobarControlador('ciclos-formativos');
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_el_contenedor_entrega_siempre_el_mismo(): void
    {
        $this->comprobarContenedor('ciclos-formativos');
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_repositorio_json(): void
    {
        $this->comprobarRepositorioJson('ciclos-formativos', self::CICLO);
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_el_alta_guarda(): void
    {
        $this->comprobarAlta('ciclos-formativos', self::CICLO, 'Técnico Superior en Repositorios de Prueba');
    }

    #[Group('ciclos-formativos')]
    public function test_ciclos_formativos_la_edicion_guarda(): void
    {
        $this->comprobarEdicion('ciclos-formativos', 1, self::CICLO, 'Técnico Superior en Repositorios de Prueba');
    }

    // ---------------------------------------------------------------------------------------------
    // Módulos formativos
    // ---------------------------------------------------------------------------------------------

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_clase_del_dominio(): void
    {
        $this->comprobarDominio('modulos-formativos', self::MODULO);
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_lista_cerrada(): void
    {
        $this->comprobarListaCerrada('modulos-formativos', 'CURSOS', ['PRIMERO', 'SEGUNDO'], 'ModuloFormativoRequest');
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_interfaz_y_sus_implementaciones(): void
    {
        $this->comprobarInterfaz('modulos-formativos');
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_repositorio_de_array(): void
    {
        $this->comprobarRepositorioDeArray('modulos-formativos', [
            0 => ['codigo_ciclo' => 'DAPW3', 'codigo' => '0483', 'nombre' => 'Sistemas Informáticos'],
        ], self::MODULO);
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_el_controlador_pide_la_interfaz(): void
    {
        $this->comprobarControlador('modulos-formativos');
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_el_contenedor_entrega_siempre_el_mismo(): void
    {
        $this->comprobarContenedor('modulos-formativos');
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_repositorio_json(): void
    {
        $this->comprobarRepositorioJson('modulos-formativos', self::MODULO);
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_el_alta_guarda(): void
    {
        $this->comprobarAlta('modulos-formativos', self::MODULO, 'Patrones de Diseño de Prueba');
    }

    #[Group('modulos-formativos')]
    public function test_modulos_formativos_la_edicion_guarda(): void
    {
        $this->comprobarEdicion('modulos-formativos', 1, self::MODULO, 'Patrones de Diseño de Prueba');
    }
}
