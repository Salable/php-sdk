<?php

namespace Salable\SDK\Api\Groups\Item\Grantees;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Salable\SDK\Models\GranteeAdd;
use Salable\SDK\Models\GranteeRemove;
use Salable\SDK\Models\GranteeReplace;

/**
 * Composed type wrapper for classes GranteeAdd, GranteeRemove, GranteeReplace
*/
class ManageGranteesRequestSchema implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GranteeAdd|null $granteeAdd Composed type representation for type GranteeAdd
    */
    private ?GranteeAdd $granteeAdd = null;
    
    /**
     * @var GranteeRemove|null $granteeRemove Composed type representation for type GranteeRemove
    */
    private ?GranteeRemove $granteeRemove = null;
    
    /**
     * @var GranteeReplace|null $granteeReplace Composed type representation for type GranteeReplace
    */
    private ?GranteeReplace $granteeReplace = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ManageGranteesRequestSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ManageGranteesRequestSchema {
        $result = new ManageGranteesRequestSchema();
        $result->setGranteeAdd(new GranteeAdd());
        $result->setGranteeRemove(new GranteeRemove());
        $result->setGranteeReplace(new GranteeReplace());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGranteeAdd() !== null || $this->getGranteeRemove() !== null || $this->getGranteeReplace() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGranteeAdd(), $this->getGranteeRemove(), $this->getGranteeReplace());
        }
        return [];
    }

    /**
     * Gets the GranteeAdd property value. Composed type representation for type GranteeAdd
     * @return GranteeAdd|null
    */
    public function getGranteeAdd(): ?GranteeAdd {
        return $this->granteeAdd;
    }

    /**
     * Gets the GranteeRemove property value. Composed type representation for type GranteeRemove
     * @return GranteeRemove|null
    */
    public function getGranteeRemove(): ?GranteeRemove {
        return $this->granteeRemove;
    }

    /**
     * Gets the GranteeReplace property value. Composed type representation for type GranteeReplace
     * @return GranteeReplace|null
    */
    public function getGranteeReplace(): ?GranteeReplace {
        return $this->granteeReplace;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getGranteeAdd(), $this->getGranteeRemove(), $this->getGranteeReplace());
    }

    /**
     * Sets the GranteeAdd property value. Composed type representation for type GranteeAdd
     * @param GranteeAdd|null $value Value to set for the GranteeAdd property.
    */
    public function setGranteeAdd(?GranteeAdd $value): void {
        $this->granteeAdd = $value;
    }

    /**
     * Sets the GranteeRemove property value. Composed type representation for type GranteeRemove
     * @param GranteeRemove|null $value Value to set for the GranteeRemove property.
    */
    public function setGranteeRemove(?GranteeRemove $value): void {
        $this->granteeRemove = $value;
    }

    /**
     * Sets the GranteeReplace property value. Composed type representation for type GranteeReplace
     * @param GranteeReplace|null $value Value to set for the GranteeReplace property.
    */
    public function setGranteeReplace(?GranteeReplace $value): void {
        $this->granteeReplace = $value;
    }

}
