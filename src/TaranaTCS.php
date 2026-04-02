<?php

declare( strict_types = 1 );

namespace Ocolin\TaranaTCS;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Ocolin\GlobalType\ENV;
use Exception;

class TaranaTCS
{
    private HTTP $http;


/* CONSTRUCTOR
----------------------------------------------------------------------------- */

    /**
     * @param string|null $host Hostname of API server.
     * @param string|null $token Auth token for API server.
     * @param array<string, mixed> $options Guzzle HTTP options.
     * @param HTTP|null $http HTTP client for mocking.
     * @throws Exception
     */
    public function __construct(
        ?string $host    = null,
        ?string $token   = null,
          array $options = [],
          ?HTTP $http    = null,
    )
    {
        $host = $host
            ?? ENV::getStringNull( name: 'TARANA_TCS_API_HOST' )
            ?? 'https://api.tcs.taranawireless.com'; // Fixed URL for this API.

        $token = $token
            ?? ENV::getStringNull( name: 'TARANA_TCS_API_TOKEN' )
            ?? throw new Exception( message: "Missing API Token." );


        $this->http = $http ?? new HTTP(
               host: $host,
              token: $token,
            options: $options,
        );
    }



/* GET METHOD
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param array<string, string|int|float|bool>|object $query HTTP query
     *  and path parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function get( string $endpoint, array|object $query = [] ) : Response
    {
        $query = (array)$query;

        return $this->http->request( path: $endpoint, query: $query );
    }



/* POST
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param array<string, string|int|float|bool>|object $query HTTP query and path parameters.
     * @param array<string, mixed>|object $body HTTP Post body parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function post(
              string $endpoint,
        array|object $query = [],
        array|object $body = []
    ) : Response
    {
        $query = (array)$query;
        $body  = (array)$body;

        return $this->http->request(
            path: $endpoint, method: 'POST', query: $query, body: $body
        );
    }



/* PUT METHOD
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param array<string, string|int|float|bool>|object $query HTTP query and path parameters.
     * @param array<string, mixed>|object $body HTTP Post body parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function put(
              string $endpoint,
        array|object $query = [],
        array|object $body = []
    ) : Response
    {
        $query = (array)$query;
        $body  = (array)$body;

        return $this->http->request(
            path: $endpoint, method: 'PUT', query: $query, body: $body
        );
    }



/* PATCH METHOD
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param array<string, string|int|float|bool>|object $query HTTP query and path parameters.
     * @param array<string, mixed>|object $body HTTP Post body parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function patch(
              string $endpoint,
        array|object $query = [],
        array|object $body = []
    ) : Response
    {
        $query = (array)$query;
        $body  = (array)$body;

        return $this->http->request(
            path: $endpoint, method: 'PATCH', query: $query, body: $body
        );
    }



/* DELETE METHOD
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param array<string, string|int|float|bool>|object $query HTTP query and path parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function delete( string $endpoint, array|object $query = [] ) : Response
    {
        $query = (array)$query;

        return $this->http->request( path: $endpoint, method: 'DELETE', query: $query );
    }



/* GENERIC REQUEST
----------------------------------------------------------------------------- */

    /**
     * @param string $endpoint API URI endpoint.
     * @param string $method HTTP method.
     * @param array<string, string|int|float|bool>|object $query HTTP query
     *  and path parameters.
     * @param array<string, mixed>|object $body HTTP Post body parameters.
     * @return Response API Client response object.
     * @throws GuzzleException
     */
    public function request(
              string $endpoint,
              string $method,
        array|object $query = [],
        array|object $body = []
    ) : Response
    {
        return $this->http->request(
              path: $endpoint,
            method: $method,
             query: $query,
              body: $body
        );
    }
}