<?php

declare( strict_types = 1 );

namespace Ocolin\TaranaTCS\Tests\Unit;

use Exception;
use GuzzleHttp\ClientInterface;
use Ocolin\TaranaTCS\HTTP;
use Ocolin\TaranaTCS\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

#[CoversClass( HTTP::class )]
class HTTPTest extends TestCase
{

    /* CONSTRUCTOR
    ----------------------------------------------------------------------------- */

    public function test_constructor_creates_instance() : void
    {
        $http = new HTTP(
            host:  'https://api.tcs.taranawireless.com',
            token: 'test-token'
        );
        $this->assertInstanceOf( HTTP::class, $http );
    }

    public function test_constructor_accepts_injected_client() : void
    {
        $client = $this->createStub( ClientInterface::class );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $this->assertInstanceOf( HTTP::class, $http );
    }


    /* REQUEST - METHOD VALIDATION
    ----------------------------------------------------------------------------- */

    public function test_request_throws_on_invalid_method() : void
    {
        $http = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $this->createStub( ClientInterface::class )
        );

        $this->expectException( Exception::class );
        $this->expectExceptionMessage( 'Invalid HTTP method: INVALID' );
        $http->request( path: '/v1/test', method: 'INVALID' );
    }

    public function test_request_accepts_valid_methods() : void
    {
        foreach( [ 'GET', 'POST', 'PUT', 'PATCH', 'DELETE' ] as $method ) {
            $client = $this->mockClientWithResponse(
                body:   json_encode([ 'data' => [], 'error' => new \stdClass() ]),
                status: 200
            );
            $http   = new HTTP(
                host:   'https://api.tcs.taranawireless.com',
                token:  'test-token',
                client: $client
            );
            $result = $http->request( path: '/v1/test', method: $method );
            $this->assertInstanceOf( Response::class, $result );
        }
    }

    public function test_request_method_is_case_insensitive() : void
    {
        $client = $this->mockClientWithResponse(
            body:   json_encode([ 'data' => [], 'error' => new \stdClass() ]),
            status: 200
        );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test', method: 'get' );
        $this->assertInstanceOf( Response::class, $result );
    }


    /* REQUEST - RESPONSE BUILDING
    ----------------------------------------------------------------------------- */

    public function test_request_returns_response_object() : void
    {
        $client = $this->mockClientWithResponse(
            body:   json_encode([ 'data' => [ 'id' => 1 ], 'error' => new \stdClass() ]),
            status: 200
        );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test' );
        $this->assertInstanceOf( Response::class, $result );
        $this->assertSame( 200, $result->status );
    }

    public function test_request_unwraps_data_on_2xx() : void
    {
        $data   = [ 'id' => 1, 'name' => 'radio-1' ];
        $client = $this->mockClientWithResponse(
            body:   json_encode([ 'data' => $data, 'error' => new \stdClass() ]),
            status: 200
        );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test' );
        $this->assertEquals( (object)$data, $result->body );
    }

    public function test_request_unwraps_error_on_non_2xx() : void
    {
        $error  = [ 'code' => 404, 'message' => 'Not found', 'status' => 'error' ];
        $client = $this->mockClientWithResponse(
            body:   json_encode([ 'data' => null, 'error' => $error ]),
            status: 404
        );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test' );
        $this->assertSame( 404, $result->status );
        $this->assertEquals( (object)$error, $result->body );
    }

    public function test_request_returns_raw_body_when_no_envelope() : void
    {
        $body   = [ 'vlanMode' => 'MDU', 'dpuManagementVlan' => 500 ];
        $client = $this->mockClientWithResponse(
            body:   json_encode( $body ),
            status: 200
        );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test' );
        $this->assertEquals( (object)$body, $result->body );
    }

    public function test_request_handles_empty_body() : void
    {
        $client = $this->mockClientWithResponse( body: '', status: 204 );
        $http   = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $result = $http->request( path: '/v1/test' );
        $this->assertSame( [], $result->body );
    }


    /* BUILD PATH
    ----------------------------------------------------------------------------- */

    public function test_path_tokens_are_replaced_from_query() : void
    {
        $client = $this->createMock( ClientInterface::class );

        $client->expects( $this->once() )
            ->method( 'request' )
            ->with(
                $this->equalTo( 'GET' ),
                $this->equalTo( '/v1/devices/abc123' ),
                $this->anything()
            )
            ->willReturn( $this->makePsrResponse(
                body:   json_encode([ 'data' => [], 'error' => new \stdClass() ]),
                status: 200
            ));

        $http = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $http->request(
            path:  '/v1/devices/{serialNumber}',
            query: [ 'serialNumber' => 'abc123' ]
        );
    }

    public function test_path_token_is_removed_from_query_after_substitution() : void
    {
        $client = $this->createMock( ClientInterface::class );

        $client->expects( $this->once() )
            ->method( 'request' )
            ->with(
                $this->anything(),
                $this->anything(),
                $this->callback( function( array $options ) {
                    return empty( $options['query']['serialNumber'] ?? null );
                })
            )
            ->willReturn( $this->makePsrResponse(
                body:   json_encode([ 'data' => [], 'error' => new \stdClass() ]),
                status: 200
            ));

        $http = new HTTP(
            host:   'https://api.tcs.taranawireless.com',
            token:  'test-token',
            client: $client
        );
        $http->request(
            path:  '/v1/devices/{serialNumber}',
            query: [ 'serialNumber' => 'abc123' ]
        );
    }


    /* HELPERS
    ----------------------------------------------------------------------------- */

    /**
     * @return MockObject&ClientInterface
     */
    private function mockClientWithResponse( string $body, int $status ) : MockObject
    {
        $client = $this->createMock( ClientInterface::class );
        $client->expects( $this->once() )
            ->method( 'request' )
            ->willReturn( $this->makePsrResponse( body: $body, status: $status ));
        return $client;
    }

    private function makePsrResponse( string $body, int $status ) : ResponseInterface
    {
        $stream = $this->createStub( StreamInterface::class );
        $stream->method( 'getContents' )->willReturn( $body );

        $response = $this->createStub( ResponseInterface::class );
        $response->method( 'getStatusCode' )->willReturn( $status );
        $response->method( 'getReasonPhrase' )->willReturn( 'OK' );
        $response->method( 'getHeaders' )->willReturn( [] );
        $response->method( 'getBody' )->willReturn( $stream );

        return $response;
    }
}