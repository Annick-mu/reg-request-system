from flask import Flask, request, jsonify
import joblib
import traceback

app = Flask(__name__)

# Load pretrained ML model
try:
    model = joblib.load("priority_model.pkl")
    print("✅ Model loaded")
except Exception as e:
    print("❌ Failed to load model:", e)
    model = None

@app.route('/')
def home():
    return "🎯 AI-Powered Request Priority Prediction API"

@app.route('/predict', methods=['POST'])
def predict():
    if not model:
        return jsonify({"error": "Model not loaded"}), 500

    try:
        data = request.get_json(force=True)
        title = data.get("title", "").strip()
        description = data.get("description", "").strip()

        if not title and not description:
            return jsonify({"error": "Title or description must be provided"}), 400

        combined = f"{title} {description}".strip().lower()

        # Predict with probability
        probs = model.predict_proba([combined])[0]
        predicted_index = probs.argmax()
        prediction = model.classes_[predicted_index]
        confidence = round(probs[predicted_index] * 100, 2)

        return jsonify({
            "predicted_priority": prediction,
            "confidence": f"{confidence}%",
            "input": {"title": title, "description": description}
        })

    except Exception as e:
        return jsonify({
            "error": "Prediction failed",
            "details": traceback.format_exc()
        }), 500

if __name__ == '__main__':
    app.run(port=5000, debug=True)
