<?php 
declare(strict_types=1);

// Capturar todsa a URL
$url = $_GET['url'] ?? 'chamado/index';

// Limpa barras extras e divide a URL em um array
$urlLimpa = trim($url,'/');
$segmentos = explode('/', $urlLimpa);

// Definir controller
$controllerNome = ucfirst($segmentos[0]). 'Controler';

// DEfinir metodo
$metodo = $segmentos[1] ?? 'index';

// Defini o parametro
$parametros = array_slice($segmentos,2);

// caminho do Controller
$caminhoArquivo = __DIR__ . "/../app/controllers{$controllerNome}.php";

if(file_exists($caminhoArquivo)){
    require_once $caminhoArquivo;
    if(class_exists($controllerNome)){
        $controller = new $controllerNome();
        if(method_exists($controller, $metodo)){
            // Chama o metodo passando os parametros
            call_user_func_array([$controller, $metodo], $parametros);
        }else{
            http_response_code(404);
            echo "<h1> erro 404</h1> <p>Ação {$metodo} não encontrada</p>";
        }
    }else{
        http_response_code(500);
        echo "<h1> erro 500</h1> <p> Classe {$controllerNome} mal configurada </p>";
    }
}else{
    http_response_code(404);
    echo "<h1> erro 404 </h1> <p> Pagina ou recurso {$segmentos[0]} não existe. </p>";
}
?>