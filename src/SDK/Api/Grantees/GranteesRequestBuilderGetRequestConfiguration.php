<?php

namespace Salable\SDK\Api\Grantees;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class GranteesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var GranteesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?GranteesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new GranteesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param GranteesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?GranteesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new GranteesRequestBuilderGetQueryParameters.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $entitlement Returns grantees who have access to this entitlement.
     * @param string|null $group Returns only grantees belonging to this group ID.
     * @param string|null $groupId Deprecated: use `group` instead.
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $owner Returns only grantees with a membership belonging to this owner ID or value.
     * @param string|null $search 
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, granteeId:asc, granteeId:desc, name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
     * @return GranteesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $after = null, ?string $before = null, ?string $entitlement = null, ?string $group = null, ?string $groupId = null, ?string $limit = null, ?string $owner = null, ?string $search = null, ?string $sort = null): GranteesRequestBuilderGetQueryParameters {
        return new GranteesRequestBuilderGetQueryParameters($after, $before, $entitlement, $group, $groupId, $limit, $owner, $search, $sort);
    }

}
