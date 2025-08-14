<?php

namespace Controller;

use Studoo\EduFramework\Core\Controller\ControllerInterface;
use Studoo\EduFramework\Core\Controller\Request;
use Studoo\EduFramework\Core\View\TwigCore;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class ContactController implements ControllerInterface
{
	public function execute(Request $request): string|null
	{
		return TwigCore::getEnvironment()->render('contact/contact.html.twig',
		    [
		        "titre"   => 'Contact',
                "method"  => $request->getHttpMethod(),
                "nom"     => $request->get('nom'),
                "prenom"     => $request->get('prenom'),
                "email"     => $request->get('email'),
		        "request" => $request
		    ]
		);
	}
}
