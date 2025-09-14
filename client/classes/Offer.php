<?php
/**
 * Class for handling Offer-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Offer extends Database
{

    public function createOffer($user_id, $description, $proposal_id)
    {
        // Prevent duplicate offer
        if ($this->hasUserAlreadyOffered($user_id, $proposal_id)) {
            return [
                "success" => false,
                "message" => "You already submitted an offer for this proposal!"
            ];
        }

        $sql = "INSERT INTO offers (user_id, description, proposal_id) VALUES (?, ?, ?)";
        $result = $this->executeNonQuery($sql, [$user_id, $description, $proposal_id]);

        return $result > 0
            ? ["success" => true, "message" => "Offer submitted successfully!"]
            : ["success" => false, "message" => "Failed to submit offer."];
    }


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

    public function getOffersByProposalID($proposal_id)
    {
        $sql = "SELECT 
                    offers.*, fiverr_clone_users.*, 
                    offers.date_added AS offer_date_added 
                FROM Offers 
                JOIN fiverr_clone_users ON 
                    offers.user_id = fiverr_clone_users.user_id
                WHERE proposal_id = ? 
                ORDER BY Offers.date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }

    public function updateOffer($description, $offer_id)
    {
        $sql = "UPDATE offers SET description = ? WHERE offer_id = ?";
        $result = $this->executeNonQuery($sql, [$description, $offer_id]);

        if ($result > 0) {
            return ["success" => true, "message" => "Offer updated successfully!"];
        } else {
            return ["success" => false, "message" => "No changes made or offer not found."];
        }
    }

    public function deleteOffer($offer_id)
    {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        $result = $this->executeNonQuery($sql, [$offer_id]);

        if ($result > 0) {
            return ["success" => true, "message" => "Offer deleted successfully!"];
        } else {
            return ["success" => false, "message" => "Offer not found or already deleted."];
        }
    }

    public function hasUserAlreadyOffered($user_id, $proposal_id)
    {
        $sql = "SELECT COUNT(*) as count FROM offers WHERE user_id = ? AND proposal_id = ?";
        $row = $this->executeQuerySingle($sql, [$user_id, $proposal_id]);
        return $row && $row['count'] > 0;
    }

}
?>