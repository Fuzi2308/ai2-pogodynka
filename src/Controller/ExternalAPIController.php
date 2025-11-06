<?php

namespace App\Controller;

use App\Form\ExternalAPIType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ExternalAPIController extends AbstractController
{
    #[Route('/external', name: 'app_external_api')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ExternalAPIType::class);
        $form->handleRequest($request);

        $weatherData = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $lon  = (float) $data['longitude'];
            $lat  = (float) $data['latitude'];

            // URL wg instrukcji (Open-Meteo)
            $apiUrl = sprintf(
                'https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=UTC',
                $lat,
                $lon
            );

            // najprostszy wariant
            $response = @file_get_contents($apiUrl);
            if ($response !== false) {
                $weatherData = json_decode($response, true);
            } else {
                $this->addFlash('danger', 'Nie udało się pobrać danych z Open-Meteo.');
            }
        }

        return $this->render('external_api/index.html.twig', [
            'form'         => $form->createView(),
            'weather_data' => $weatherData,
        ]);

    }
}
