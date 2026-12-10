import axios from "axios";
import TransactionStatus from "./TransactionStatus";

class NamiPaymentGatewayService {
    //  REGISTER = 17;
    //  PURCHASE = 0;
    //  START_SESSION = 18;
    // TO CHECK REGISTER STATUS 24

    constructor(baseUrl = "http://localhost:9099") {
        this.baseUrl = baseUrl;
    }

    async checkConnection(payload = {}) {
        const url = `${this.baseUrl}/tcp-ip/connect`;

        console.log("Check connection payload:", payload);

        try {
            const response = await axios.post(url, payload);

            if (response.data !== 0) {
                throw new Error("Connection failed.");
            }

            return true;
        } catch (error) {
            throw new Error(error.message);
        }
    }

    async registerTransaction(payload, is_purchase = false) {
        const url = `${this.baseUrl}/performTransactionTCPIP`;

        console.log("Register transaction payload:", payload);

        try {
            const response = await axios.post(url, payload);

            //   if (response.data.statusCode && ![0, 1, 3, 7, 87, 89].includes(response.data.statusCode)) {
            if (response.data.statusCode != null) {
                throw new Error(response.data.statusMessage || "Unknown error");
            }

            if (is_purchase) {
                const transactionObject = response.data;
                const transactionString = transactionObject.transaction;
                const transactionArray = transactionString.split(";");

                const successResponseCodes = [
                    "00",
                    "000",
                    "0",
                    1,
                    3,
                    7,
                    87,
                    89,
                ];

                if (
                    !successResponseCodes.includes(transactionArray[2] ?? 301)
                ) {
                    throw new Error(
                        TransactionStatus[transactionArray[2]] ||
                            "Unknown error"
                    );
                }
            }

            console.log("Register transaction response:", response.data + " " + "is purchase" + is_purchase);

            return response.data;
        } catch (error) {
            throw new Error(error.message);
        }
    }

    async checkRegisterStatusOrStartSession(payload) {
        //only payload ttype will be different 24 for check register status and 18 for start session
        const url = `${this.baseUrl}/performTransactionTCPIP`;

        console.log("Check register status payload:", payload);

        try {
            const response = await axios.post(url, payload);

            if (response.data.statusCode != null) {
                throw new Error(response.data.statusMessage || "Unknown error");
            }

            const transactionObject = response.data;
            const transactionString = transactionObject.transaction;
            const transactionArray = transactionString.split(";");
            const transactionStatus = transactionArray[2];

            if (transactionStatus === "00") {
                return true;
            }

            return false;
        } catch (error) {
            throw new Error(error.message);
        }
    }

    // Other methods can be added here
}

export default NamiPaymentGatewayService;
