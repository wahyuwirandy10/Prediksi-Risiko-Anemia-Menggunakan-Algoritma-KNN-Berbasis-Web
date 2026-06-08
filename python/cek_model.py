import pickle
import os

model_path = os.path.join(os.path.dirname(__file__), 'knn_model.pkl')

with open(model_path, 'rb') as f:
    data = pickle.load(f)

print(data)