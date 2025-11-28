<?php

namespace App\Controller;

use App\Repository\PropertyRepository;
use App\Repository\FurnitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(PropertyRepository $propertyRepository, FurnitureRepository $furnitureRepository): Response
    {
        // ✅ Metrics based on real data
        $metrics = [
            'total_properties' => $propertyRepository->count([]),  // All properties
            'properties_pending' => $propertyRepository->count(['status' => 'PENDING']), // Pending
            'properties_sold' => $propertyRepository->count(['status' => 'SOLD']), // Sold
            'total_furnitures' => $furnitureRepository->count([]),
            'furnitures_sold' => $furnitureRepository->count(['status' => 'SOLD']),
            'total_revenue' => '₱0', // Update later if needed
        ];

        $transactions = [
            [
                'order_id' => '',
                'customer_name' => '',
                'property_name' => '',
                'purchase_type' => '',
                'price' => '',
                'date' => ''
            ],
        ];

        return $this->render('dashboard/index.html.twig', [
            'metrics' => $metrics,
            'transactions' => $transactions,
            'company_name' => 'THE AMANTILLO PROPERTY CO.',
            'tagline' => 'Invest with confidence, Live with pride'
        ]);
    }
}
