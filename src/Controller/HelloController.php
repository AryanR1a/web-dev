<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Storage\Proxy\AbstractProxy;
use Symfony\Component\Routing\Attribute\Route;
use DateTime;

class HelloController extends AbstractController
{
    #[Route("/about")]
    public function about(): Response
    {
        $student = [
            "name" => "Zikrulloh Shokirov",
            "group" => "B9124-02.03.01",
            "course" => "2",
            "year" => "20",
        ];

        return $this -> render("hello/about.html.twig", [
            "student" => $student
        ]);
    }

    #[Route("/not-found")]
    public function notfound(): Response
    {
        return new Response(
            "<h1>Eror 404</h1><p>Page not found</p>",
            404
        );
    }

    #[Route("/blog/{id}")]
    public function blog(int $id): Response
    {
        return $this -> render("hello/blog.html.twig", [
            "id" => $id
        ]);
    }

    #[Route("/method")]
    public function method(Request $request): Response
    {
        $method = $request->getMethod();
        return new Response("HTTP method for this request: $method");
    }



    // #[Route("/test")]
    // public function test(Request $request): Response
    // {
    //     return new Response("Test response and IP: " . $request->getClientIp());
    // }
    
    // #[Route("/test/lucky/{number}")]
    // public function lucky(int $number): Response
    // {
    //     return new Response("Your lucky number is $number");
    // }
    
    // #[Route("/test/create", methods: ["POST", "GET"])]
    // public function createSome(): Response
    // {
    //     return new Response("", 201);
    // }


    #[Route("test/twig/{name}")]
    public function twigIndex(string $name): Response
    {
        $now = new DateTime();
        return $this->render("hello/index.html.twig",
        [
            "name" => $name,
            "now" => $now->format("c")
        ]);
    }
    
}