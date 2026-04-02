<?php

declare( strict_types = 1 );

namespace Ocolin\TaranaTCS\Tests\Unit;

use Exception;
use Ocolin\TaranaTCS\HTTP;
use Ocolin\TaranaTCS\Response;
use Ocolin\TaranaTCS\TaranaTCS;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[CoversClass( TaranaTCS::class )]
class TaranaTCSTest extends TestCase
{

    /* CONSTRUCTOR
    ----------------------------------------------------------------------------- */

    public function test_constructor_creates_instance_with_explicit_args() : void
    {
        $tcs = new TaranaTCS(
            host:  'https://api.tcs.taranawireless.com',
            token: 'test-token'
        );
        $this->assertInstanceOf( TaranaTCS::class, $tcs );
    }

    public function test_constructor_uses_env_host_when_no_host_provided() : void
    {
        $tcs = new TaranaTCS( token: 'test-token' );
        $this->assertInstanceOf( TaranaTCS::class, $tcs );
    }

    public function test_constructor_uses_env_token_when_no_token_provided() : void
    {
        $tcs = new TaranaTCS( host: 'https://api.tcs.taranawireless.com' );
        $this->assertInstanceOf( TaranaTCS::class, $tcs );
    }

    public function test_constructor_uses_default_host_when_no_host_in_env() : void
    {
        $original = $_ENV['TARANA_TCS_API_HOST'] ?? null;
        unset( $_ENV['TARANA_TCS_API_HOST'] );

        $tcs = new TaranaTCS( token: 'test-token' );
        $this->assertInstanceOf( TaranaTCS::class, $tcs );

        if( $original !== null ) { $_ENV['TARANA_TCS_API_HOST'] = $original; }
    }

    public function test_constructor_throws_when_token_missing() : void
    {
        $original = $_ENV['TARANA_TCS_API_TOKEN'] ?? null;
        unset( $_ENV['TARANA_TCS_API_TOKEN'] );

        $this->expectException( Exception::class );
        $this->expectExceptionMessage( 'Missing API Token.' );
        new TaranaTCS( host: 'https://api.tcs.taranawireless.com' );

        if( $original !== null ) { $_ENV['TARANA_TCS_API_TOKEN'] = $original; }
    }

    public function test_constructor_accepts_injected_http() : void
    {
        $http = $this->createStub( HTTP::class );
        $tcs  = new TaranaTCS( token: 'test-token', http: $http );
        $this->assertInstanceOf( TaranaTCS::class, $tcs );
    }


    /* GET
    ----------------------------------------------------------------------------- */

    public function test_get_calls_http_request_with_correct_args() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();

        $http->expects( $this->once() )
            ->method( 'request' )
            ->with(
                '/v1/devices',
                'GET',
                [ 'limit' => 10 ]
            )
            ->willReturn( $response );

        $tcs    = new TaranaTCS( token: 'test-token', http: $http );
        $result = $tcs->get( endpoint: '/v1/devices', query: [ 'limit' => 10 ] );

        $this->assertSame( $response, $result );
    }

    public function test_get_accepts_object_query() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();
        $query    = (object)[ 'limit' => 10 ];

        $http->expects( $this->once() )
            ->method( 'request' )
            ->willReturn( $response );

        $tcs = new TaranaTCS( token: 'test-token', http: $http );
        $tcs->get( endpoint: '/v1/devices', query: $query );
    }


    /* POST
    ----------------------------------------------------------------------------- */

    public function test_post_calls_http_request_with_correct_args() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();

        $http->expects( $this->once() )
            ->method( 'request' )
            ->with(
                path:   '/v1/devices',
                method: 'POST',
                query:  [],
                body:   [ 'name' => 'radio-1' ]
            )
            ->willReturn( $response );

        $tcs    = new TaranaTCS( token: 'test-token', http: $http );
        $result = $tcs->post( endpoint: '/v1/devices', body: [ 'name' => 'radio-1' ] );

        $this->assertSame( $response, $result );
    }

    public function test_post_accepts_object_body() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();
        $body     = (object)[ 'name' => 'radio-1' ];

        $http->expects( $this->once() )
            ->method( 'request' )
            ->willReturn( $response );

        $tcs = new TaranaTCS( token: 'test-token', http: $http );
        $tcs->post( endpoint: '/v1/devices', body: $body );
    }


    /* PUT
    ----------------------------------------------------------------------------- */

    public function test_put_calls_http_request_with_correct_args() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();

        $http->expects( $this->once() )
            ->method( 'request' )
            ->with(
                path:   '/v1/devices',
                method: 'PUT',
                query:  [],
                body:   [ 'name' => 'radio-1' ]
            )
            ->willReturn( $response );

        $tcs    = new TaranaTCS( token: 'test-token', http: $http );
        $result = $tcs->put( endpoint: '/v1/devices', body: [ 'name' => 'radio-1' ] );

        $this->assertSame( $response, $result );
    }


    /* PATCH
    ----------------------------------------------------------------------------- */

    public function test_patch_calls_http_request_with_correct_args() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();

        $http->expects( $this->once() )
            ->method( 'request' )
            ->with(
                path:   '/v1/devices',
                method: 'PATCH',
                query:  [],
                body:   [ 'name' => 'radio-1' ]
            )
            ->willReturn( $response );

        $tcs    = new TaranaTCS( token: 'test-token', http: $http );
        $result = $tcs->patch( endpoint: '/v1/devices', body: [ 'name' => 'radio-1' ] );

        $this->assertSame( $response, $result );
    }


    /* DELETE
    ----------------------------------------------------------------------------- */

    public function test_delete_calls_http_request_with_correct_args() : void
    {
        $response = $this->makeResponse();
        $http     = $this->mockHttp();

        $http->expects( $this->once() )
            ->method( 'request' )
            ->with(
                path:   '/v1/devices',
                method: 'DELETE',
                query:  [ 'id' => 1 ]
            )
            ->willReturn( $response );

        $tcs    = new TaranaTCS( token: 'test-token', http: $http );
        $result = $tcs->delete( endpoint: '/v1/devices', query: [ 'id' => 1 ] );

        $this->assertSame( $response, $result );
    }


    /* HELPERS
    ----------------------------------------------------------------------------- */

    /**
     * @return MockObject&HTTP
     */
    private function mockHttp() : MockObject
    {
        return $this->createMock( HTTP::class );
    }

    private function makeResponse() : Response
    {
        return new Response(
            status:        200,
            statusMessage: 'OK',
            headers:       [],
            body:          null,
        );
    }
}