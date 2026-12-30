<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Response, Request};
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
class PageController extends AbstractController{
    #[Route("/", "home")]
    public function home() : Response {
        return $this->render("home.html.twig", ["title" => "home", "header" => "home", "text" => "Welcome to my house, baby take control now", "path" => "help"]);
    } 
    #[Route("/help", "help")]
    public function help() : Response {
        return $this->render("help.html.twig", ["title" => "this is help page", "header" => "Help Page", "text" => "helpfull info", "path" => "/"]);
    }
    #[Route("/info", "info")]
    public function info() : Response {
        return $this->render("info.html.twig", ["title" => "Info", "header" => "Info page", "text" => "No info here", "extra_text" => "No extra info"]);
    }
}