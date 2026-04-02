<?php

declare( strict_types = 1 );

namespace Ocolin\TaranaTCS;

use Exception;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

class HTTP
{
    /**
     * @var ClientInterface Guzzle HTTP client.
     */
    private ClientInterface $client;

    /**
     * Allowed HTTP methods.
     */
    private const array VALID_METHODS = [
        'GET',
        'PUT',
        'POST',
        'PATCH',
        'DELETE',
    ];


/* CONSTRUCTOR
----------------------------------------------------------------------------- */

    /**
     * @param string $host Hostname of Tarana API.
     * @param string $token Authentication token.
     * @param array<string, mixed> $options Guzzle HTTP options.
     * @param ClientInterface|null $client Guzzle client for mocking.
     */
    public function __construct(
        string $host,
        string $token,
         array $options = [],
        ?ClientInterface $client = null
    )
    {
        $host = rtrim( string: $host, characters: '/' );
        $this->client = $client ?? new GuzzleClient(
            array_merge(
                [
                    'timeout'         => 20,
                    'connect_timeout' => 20,
                    'verify'          => false,
                ],
                $options,
                [
                    'base_uri'    => $host,
                    'http_errors' => false,
                    'headers' => [
                        'X-API-Key'     => $token,
                        'Accept'        => 'application/json',
                        'Content-Type'  => 'application/json; charset=utf-8',
                        'User-Agent'    => 'Tarana TCS Client 3.0',
                    ]
                ]
            )
        );
    }



/* SEND HTTP REQUEST
----------------------------------------------------------------------------- */

    /**
     * @param string $path Endpoint URI path.
     * @param string $method HTTP method.
     * @param array<string, string|int|float|bool> $query HTTP query parameters.
     * @param array<string, mixed> $body HTTP POST body content.
     * @return Response
     * @throws Exception
     * @throws GuzzleException
     */
    public function request(
        string $path,
        string $method  = 'GET',
         array $query   = [],
         array $body    = [],
    ) : Response
    {
        $method = strtoupper( string: $method );

        if( !in_array(
            needle: $method, haystack: self::VALID_METHODS, strict: true )
        ) {
            throw new Exception(  message: "Invalid HTTP method: {$method}" );
        }

        $path = self::buildPath( path: $path, query: $query );

        $options = [ 'query' => $query ];
        if( !empty( $body ) ) { $options['json'] = $body; }

        return self::buildResponse( response: $this->client->request(
            method: $method,
               uri: $path,
           options: $options
        ));
    }



/* BUILD URI PATH
----------------------------------------------------------------------------- */

    /**
     * Replaces any variable tokens in URI path and replaces with values.
     *
     * @param string $path HTTP URI path.
     * @param array<string, string|int|float|bool> $query HTTP query and path
        parameters.
     * @return string Interpolated URI path.
     */
    private static function buildPath( string $path, array &$query ): string
    {
        if( !str_contains( haystack: $path, needle: '{' )) { return $path; }

        foreach( $query as $key => $value )
        {
            if( str_contains( haystack: $path, needle: "{{$key}}" )) {
                $path = str_replace(
                    search: "{{$key}}", replace: (string)$value, subject: $path
                );
                unset( $query[$key] );
            }
        }

        return $path;
    }



/* BUILD HTTP RESPONSE OBJECT
----------------------------------------------------------------------------- */

    /**
     * @param ResponseInterface $response Guzzle PSR Response object.
     * @return Response API client response object.
     * @throws Exception
     */
    private static function buildResponse( ResponseInterface $response ): Response
    {
        $status = $response->getStatusCode();
        $body = json_decode( $response->getBody()->getContents());
        if( !is_object( $body ) AND !is_array( $body )) { $body = []; }
        if(
            is_object( $body ) AND
            property_exists( $body, 'data' ) AND
            property_exists( $body, 'error' )
        ) {
            $body = ( $status >= 200 AND $status < 300 )
                ? $body->data
                : $body->error;
        }

        return new Response(
            status:        $status,
            statusMessage: $response->getReasonPhrase(),
            headers:       $response->getHeaders(),
            body:          $body,
        );
    }
}