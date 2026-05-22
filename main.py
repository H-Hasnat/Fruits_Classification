import torch
import torch.nn as nn
from torchvision import models, transforms
from PIL import Image
import io
from fastapi import FastAPI, File, UploadFile
from typing import List
import torch.nn.functional as F
app = FastAPI()


device = "cuda" if torch.cuda.is_available() else "cpu"
loaded_model = models.vgg16(weights=None)
num_features = loaded_model.classifier[0].in_features

loaded_model.classifier = nn.Sequential(
    nn.Flatten(),
    nn.Linear(num_features, 512),
    nn.BatchNorm1d(512),
    nn.ReLU(inplace=True),
    nn.Dropout(0.3),
    nn.Linear(512, 256),
    nn.BatchNorm1d(256),
    nn.ReLU(inplace=True),
    nn.Dropout(0.3),
    nn.Linear(256, 141) # 141 classes
)

loaded_model.load_state_dict(torch.load('best_fruit_model.pth', map_location=device))
loaded_model.to(device)
loaded_model.eval()


class_names = ['Almonds 1', 'Apple 10', 'Apple 11', 'Apple 12', 'Apple 13', 'Apple 14', 'Apple 17', 'Apple 18', 'Apple 19', 'Apple 20', 'Apple 21', 'Apple 22', 'Apple 23', 'Apple 5', 'Apple 6', 'Apple 7', 'Apple 8', 'Apple 9', 'Apple Braeburn 1', 'Apple Red Yellow 2', 'Avocado Black 1', 'Avocado Black 2', 'Avocado Green 1', 'Banana 3', 'Banana 4', 'Beans 1', 'Blackberry 1', 'Blackberry 2', 'Blackberry 3', 'Blackberry 4', 'Blackberry 5', 'Cabbage red 1', 'Cactus fruit green 1', 'Cactus fruit red 1', 'Caju seed 1', 'Cantaloupe 3', 'Carambola 2', 'Carrot 1', 'Cherimoya 1', 'Cherry 3', 'Cherry 4', 'Cherry 5', 'Cherry Rainier 2', 'Cherry Rainier 3', 'Cherry Sour 1', 'Cherry Wax 1', 'Cherry Wax 2', 'Cherry Wax Red 2', 'Cherry Wax Red 3', 'Cucumber 1', 'Cucumber 10', 'Cucumber 11', 'Cucumber 3', 'Cucumber 4', 'Cucumber 5', 'Cucumber 6', 'Cucumber 7', 'Cucumber 8', 'Cucumber 9', 'Dates 2', 'Ginger 2', 'Gooseberry 1', 'Grape not ripen 1', 'Grape pink 2', 'Nectarine Flat 2', 'Nut 1', 'Nut 2', 'Nut 3', 'Nut 4', 'Nut 5', 'Onion 2', 'Onion Red 2', 'Onion White 2', 'Orange 2', 'Orange 3', 'Orange peeled 1', 'Papaya 2', 'Peach 3', 'Peach 4', 'Peach 5', 'Peach 6', 'Peanut shell 1x 1', 'Pear 1', 'Pear 10', 'Pear 11', 'Pear 12', 'Pear 13', 'Pear 3', 'Pear 5', 'Pear 6', 'Pear 7', 'Pear 8', 'Pear 9', 'Pear common 1', 'Pepper 1', 'Pepper 2', 'Pepper Orange 2', 'Pepper Red 2', 'Pepper Red 3', 'Pepper Red 4', 'Pepper Red 5', 'Pistachio 1', 'Plum 4', 'Plum 5', 'Quince 2', 'Quince 3', 'Quince 4', 'Raspberry 2', 'Raspberry 3', 'Raspberry 4', 'Raspberry 5', 'Raspberry 6', 'Strawberry 2', 'Strawberry 3', 'Tomato 1', 'Tomato 10', 'Tomato 5', 'Tomato 7', 'Tomato 8', 'Tomato 9', 'Tomato Cherry Maroon 1', 'Tomato Cherry Orange 1', 'Tomato Cherry Red 2', 'Tomato Cherry Yellow 1', 'Tomato Maroon 2', 'Zucchini Green 1', 'Zucchini dark 1', 'apple_crimson_snow_1', 'apple_golden_1', 'apple_golden_2', 'apple_golden_3', 'apple_granny_smith_1', 'apple_pink_lady_1', 'apple_red_1', 'apple_red_2', 'apple_red_3', 'apple_red_delicios_1', 'apple_red_yellow_1', 'cabbage_white_1', 'eggplant_long_1', 'zucchini_1']


transform = transforms.Compose([
    transforms.Resize((224, 224)),
    transforms.ToTensor(),
    transforms.Normalize(mean=[0.485, 0.456, 0.406], std=[0.229, 0.224, 0.225])
])


import torch.nn.functional as F



@app.post("/predict/")
async def predict_multiple_images(images: List[UploadFile] = File(...)):
    results = []
    total_confidence = 0

    for file in images:
        image_data = await file.read()
        img = Image.open(io.BytesIO(image_data)).convert("RGB")
        img_tensor = transform(img).unsqueeze(0).to(device)

        with torch.no_grad():
            output = loaded_model(img_tensor)

            probabilities = F.softmax(output, dim=1)
            confidence, predicted_idx = torch.max(probabilities, 1)

        fruit_name = class_names[predicted_idx.item()]


        total_confidence += (confidence.item() * 100)

        results.append({
            "filename": file.filename,
            "prediction": fruit_name
        })


    overall_accuracy = total_confidence / len(images) if len(images) > 0 else 0


    return {
        "overall_accuracy": round(overall_accuracy, 2),
        "predictions": results
    }
