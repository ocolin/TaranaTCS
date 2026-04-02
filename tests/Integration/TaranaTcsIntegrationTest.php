<?php

declare( strict_types = 1 );

namespace Ocolin\TaranaTCS\Test\Integration;

use Ocolin\TaranaTCS\TaranaTCS;
use PHPUnit\Framework\TestCase;
use Ocolin\EasyEnv\Env;

class TaranaTcsIntegrationTest extends TestCase
{
    private static TaranaTCS $taranaTCS;

    public function testTaranaTcsGet() : void
    {
        $output = self::$taranaTCS->post(
            endpoint: '/v1/network/radios/search',
            body: [ 'filter' => [ 'deviceType' => 'RN' ]]
        );
        $this->assertIsObject( $output );
        $this->assertObjectHasProperty( 'status', $output );
        $this->assertSame( 200, $output->status );
        $this->assertObjectHasProperty( 'body', $output );
        $this->assertIsObject( $output->body );
        $this->assertObjectHasProperty( 'items', $output->body );
        $this->assertIsArray( $output->body->items );
    }



    public static function setUpBeforeClass(): void
    {
        Env::load( files: __DIR__ . '/../../.env' );
        self::$taranaTCS = new TaranaTCS();
    }
}