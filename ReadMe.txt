use ArvinPass\Laravel\Facades\ArvinPass;

$data = ArvinPass::createPayment(
    25.50,
    'ORDER-123',
    route('webhooks.arvinpass'),
    route('orders.show', ['id' => 123])
);
