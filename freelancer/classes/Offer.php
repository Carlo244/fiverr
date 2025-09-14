<?php
/**
 * Class for handling Offer-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Offer extends Database
{

    /**
     * Check if a user already submitted an offer for a specific proposal
     */
    public function hasSubmittedOffer($user_id, $proposal_id)
    {
        $sql = "SELECT COUNT(*) FROM offers WHERE user_id = ? AND proposal_id = ?";
        $result = $this->executeQuerySingle($sql, [$user_id, $proposal_id]);
        return $result && $result['COUNT(*)'] > 0;
    }

    /**
     * Creates a new Offer (only if not already submitted).
     */
    public function createOffer($user_id, $description, $proposal_id)
    {
        if ($this->hasSubmittedOffer($user_id, $proposal_id)) {
            return [
                "success" => false,
                "message" => "Error: You already submitted an offer for this proposal."
            ];
        }

        $sql = "INSERT INTO offers (user_id, description, proposal_id) VALUES (?, ?, ?)";
        $this->executeNonQuery($sql, [$user_id, $description, $proposal_id]);

        return [
            "success" => true,
            "message" => "Offer submitted successfully!"
        ];
    }

    /**
     * Retrieves Offers from the database.
     */
    public function getOffers($offer_id = null)
    {
        if ($offer_id) {
            $sql = "SELECT * FROM offers WHERE offer_id = ?";
            return $this->executeQuerySingle($sql, [$offer_id]);
        }
        $sql = "SELECT * FROM offers 
                JOIN fiverr_clone_users ON offers.user_id = fiverr_clone_users.user_id 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Get offers by Proposal ID
     */
    public function getOffersByProposalID($proposal_id)
    {
        $sql = "SELECT 
                    offers.*, fiverr_clone_users.*, 
                    offers.date_added AS offer_date_added 
                FROM offers
                JOIN fiverr_clone_users ON offers.user_id = fiverr_clone_users.user_id
                WHERE proposal_id = ? 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }

    /**
     * Updates an Offer.
     */
    public function updateOffer($description, $offer_id)
    {
        $sql = "UPDATE offers SET description = ? WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$description, $offer_id]);
    }

    /**
     * Deletes an Offer.
     */
    public function deleteOffer($offer_id)
    {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$offer_id]);
    }
}
?>