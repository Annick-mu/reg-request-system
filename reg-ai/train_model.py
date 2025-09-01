# train_model.py

import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import Pipeline
import joblib

# ----------------------------
# 📊 Enhanced labeled dataset for priority prediction
# ----------------------------
data = [
    # 🔴 Critical priority examples
    {"text": "Transformer exploded and fire started", "priority": "Critical"},
    {"text": "Live wire has fallen in the street", "priority": "Critical"},
    {"text": "There’s a fire caused by a power surge", "priority": "Critical"},
    {"text": "Sparking from the meter box", "priority": "Critical"},
    {"text": "Life-threatening shock hazard detected", "priority": "Critical"},
    {"text": "Electric pole leaning on house", "priority": "Critical"},
    {"text": "Pole falling and endangering pedestrians", "priority": "Critical"},
    {"text": "High voltage wire fallen and sparking", "priority": "Critical"},
    {"text": "Fire and smoke coming from junction box", "priority": "Critical"},
    {"text": "Severe hazard in transformer zone", "priority": "Critical"},
    {"text": "Burning wires and explosion reported", "priority": "Critical"},
    {"text": "Voltage fluctuation in my house", "priority": "Critical"},
    {"text": "Frequent power outage in my sector", "priority": "Critical"},
    {"text": "Transformer making loud noises", "priority": "Critical"},
    {"text": "Electric pole leaning dangerously", "priority": "Critical"},
    {"text": "Outage has lasted more than 12 hours", "priority": "Critical"},
    {"text": "Dangerously tilted pole on the street", "priority": "Critical"},
    {"text": "Electric pole is about to fall", "priority": "Critical"},
    {"text": "Power goes up and down randomly", "priority": "Critical"},
    {"text": "Pole shaking heavily in wind", "priority": "Critical"},
    {"text": "Unstable voltage since yesterday", "priority": "Critical"},

    # 🟡 Medium priority examples
    {"text": "Requesting a new line setup", "priority": "Medium"},
    {"text": "Applying for new electricity connection", "priority": "Medium"},
    {"text": "Billing amount is incorrect", "priority": "Medium"},
    {"text": "Need assistance with prepaid meter", "priority": "Medium"},
    {"text": "Requesting installation of new meter", "priority": "Medium"},
    {"text": "Delayed service, no technician arrived", "priority": "Medium"},
    {"text": "Appointment missed, no response from REG", "priority": "Medium"},
    {"text": "Technician didn't show up as scheduled", "priority": "Medium"},
    {"text": "Prepaid meter not loading units", "priority": "Medium"},
    {"text": "Wrong bill received this month", "priority": "Medium"},

    # ⚪ Low priority examples
    {"text": "How do I apply for REG services?", "priority": "Low"},
    {"text": "Inquiry about meter types available", "priority": "Low"},
    {"text": "I want to know your service hours", "priority": "Low"},
    {"text": "Can I update my contact details?", "priority": "Low"},
    {"text": "Just curious about REG tariff plans", "priority": "Low"},
    {"text": "Is there a way to track unit usage?", "priority": "Low"},
    {"text": "What are the REG working days?", "priority": "Low"},
    {"text": "Can I change my email in your system?", "priority": "Low"}
]

# ----------------------------
# 📄 Convert dataset to DataFrame
# ----------------------------
df = pd.DataFrame(data)

# ----------------------------
# 🤖 Build ML pipeline with:
# - TfidfVectorizer: converts text to numerical features
# - LogisticRegression: classification model
# ----------------------------
model = Pipeline([
    ('tfidf', TfidfVectorizer(lowercase=True, stop_words='english')),  # remove stopwords, normalize case
    ('clf', LogisticRegression(max_iter=1000))  # higher iterations for convergence
])


# 🎯 Train the model
# ----------------------------
model.fit(df['text'], df['priority'])

# ----------------------------
# 💾 Save the model for later use by Flask API
# ----------------------------
joblib.dump(model, "priority_model.pkl")

print("✅ Model trained and saved as priority_model.pkl using Logistic Regression")
