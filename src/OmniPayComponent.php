<?php

namespace nedarta\omnipay;

use Omnipay\Omnipay;
use Omnipay\Common\GatewayInterface;
use yii\base\Component;
use yii\base\InvalidConfigException;

/**
 * OmniPayComponent acts as a Yii 2 component wrapper for a single Omnipay payment gateway.
 *
 * Designed for Stripe / PayPal / multi-gateway Yii2 applications.
 *
 * @author Edgars Karlsons <edgars@nedarta.com>
 * @package nedarta\omnipay
 */
class OmniPayComponent extends Component
{
    /**
     * @var string The Omnipay gateway name (e.g. 'Stripe', 'PayPal_Express')
     */
    public string $gateway = '';

    /**
     * @var bool|null Optional shortcut to configure testMode
     */
    public ?bool $testMode = null;

    /**
     * @var string|null Optional shortcut to configure currency
     */
    public ?string $currency = null;

    /**
     * @var array Gateway config parameters (api keys, secrets, etc.)
     */
    public array $parameters = [];

    /**
     * @var GatewayInterface|null The instantiated Omnipay gateway instance
     */
    private ?GatewayInterface $gatewayInstance = null;

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();
        $this->initGateway();
    }

    /**
     * Initialize Omnipay gateway instance with clear precedence rules.
     *
     * This method creates a fresh gateway instance and applies configuration parameters.
     *
     * @throws InvalidConfigException If the gateway name is invalid or configuration fails.
     */
    protected function initGateway(): void
    {
        if ($this->gateway === '') {
            throw new InvalidConfigException('Gateway must be a non-empty string (e.g. Stripe, PayPal_Rest)');
        }

        try {
            $this->gatewayInstance = Omnipay::create($this->gateway);

            $params = $this->parameters;

            // Explicit property overrides take precedence over parameters array values
            if ($this->testMode !== null) {
                $params['testMode'] = $this->testMode;
            }

            if ($this->currency !== null) {
                $params['currency'] = $this->currency;
            }

            $this->gatewayInstance->initialize($params);
        } catch (\Throwable $e) {
            throw new InvalidConfigException(
                "Failed to initialize gateway '{$this->gateway}': " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /**
     * Dynamically update parameters and reinitialize the gateway instance.
     *
     * Useful when switching credentials or runtime configuration.
     *
     * @param array $parameters
     */
    public function setParameters(array $parameters): void
    {
        $this->reinitialize(['parameters' => $parameters]);
    }

    /**
     * Reinitialize the component dynamically with a custom config array.
     *
     * Uses Yii property safety checks to prevent silent misconfigurations.
     *
     * @param array $config
     * @throws InvalidConfigException
     */
    public function reinitialize(array $config = []): void
    {
        foreach ($config as $key => $value) {
            if (!property_exists($this, $key) || !$this->canSetProperty($key)) {
                throw new InvalidConfigException(
                    "Unknown or read-only property: " . static::class . "::{$key}"
                );
            }

            $this->$key = $value;
        }

        $this->initGateway();
    }

    /**
     * Access raw gateway instance with safe lazy-initialization guard.
     *
     * @return GatewayInterface
     */
    public function getGateway(): GatewayInterface
    {
        if ($this->gatewayInstance === null) {
            $this->initGateway();
        }

        return $this->gatewayInstance;
    }

    /**
     * Proxy all Omnipay methods through the safety layer.
     *
     * @param string $name
     * @param array $params
     * @return mixed
     */
    public function __call($name, $params)
    {
        $gateway = $this->getGateway();

        return $gateway->{$name}(...$params);
    }
}