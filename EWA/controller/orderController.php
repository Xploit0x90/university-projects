<?php
require_once '../../EWA_Framework/App/Core/BaseController.php';
require_once __DIR__ . '/../model/orderModel.php';

class OrderController extends BaseController {
    
    /**
     * Process incoming HTTP request data (GET, POST, etc.)
     */
    public function processData(): void {
        // Handle form submissions here if needed
        // For now, we'll leave it empty
    }

    /**
     * Retrieve all data necessary for the response
     */
    private function getData(): array {
        $model = new OrderModel();
        $pizzas = $model->getAllPizzas();
        
        return [
            'pizzas' => $pizzas
        ];
    }

    /**
     * Generate the full response output
     */
    public function generateResponse(): void {
        $data = $this->getData();
        $viewPath = __DIR__ . '/../view/order.view.php';
        $this->renderHtml($viewPath, $data);
    }

    /**
     * Handles the full request lifecycle
     */
    public function handleRequest(): void {
        $this->processData();
        $this->generateResponse();
    }
}