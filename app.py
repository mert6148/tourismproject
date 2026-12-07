from json import JSONDecodeError

import uvicorn
from pydantic import ValidationError
from starlette.applications import Starlette
from starlette.requests import Request
from starlette.responses import JSONResponse, Response
from starlette.routing import Route

from app_requests import LoginRequest, RegisterRequest
from routes.command_data import COMMANDS


async def health(request: Request) -> JSONResponse:
    return JSONResponse({"status": "ok", "path": request.url.path})


async def list_commands(request: Request) -> JSONResponse:
    toolchain = request.path_params.get("toolchain")
    if toolchain is not None and toolchain not in COMMANDS:
        return JSONResponse({"message": "Unknown toolchain."}, status_code=404)

    query = request.query_params.get("q", "").casefold()
    toolchains = {toolchain: COMMANDS[toolchain]} if toolchain else COMMANDS
    result = {
        name: [
            command
            for command in commands
            if not query
            or query in name.casefold()
            or query in command["title"].casefold()
            or query in command["command"].casefold()
            or query in command["description"].casefold()
        ]
        for name, commands in toolchains.items()
    }

    return JSONResponse({"data": result, "execution_enabled": False})


async def validate_request(
    request: Request,
    model: type[RegisterRequest] | type[LoginRequest],
) -> Response:
    try:
        payload = await request.json()
    except (JSONDecodeError, UnicodeDecodeError):
        return JSONResponse({"message": "Request body must be valid JSON."}, status_code=400)

    if not isinstance(payload, dict):
        return JSONResponse({"message": "Request body must be a JSON object."}, status_code=400)

    try:
        parsed = model.model_validate(payload)
    except ValidationError as error:
        errors = [
            {
                "field": ".".join(str(part) for part in item["loc"]),
                "message": item["msg"],
                "code": item["type"],
            }
            for item in error.errors()
        ]
        return JSONResponse({"message": "Request validation failed.", "errors": errors}, status_code=422)

    return JSONResponse(
        {
            "valid": True,
            "message": "Payload validated. Account creation and authentication are not configured.",
            "data": {"email": parsed.email, "username": parsed.username},
        },
        status_code=202,
    )


async def validate_register(request: Request) -> Response:
    return await validate_request(request, RegisterRequest)


async def validate_login(request: Request) -> Response:
    return await validate_request(request, LoginRequest)


routes = [
    Route("/health", health, methods=["GET"]),
    Route("/api/commands", list_commands, methods=["GET"]),
    Route("/api/commands/{toolchain:str}", list_commands, methods=["GET"]),
    Route("/api/requests/register/validate", validate_register, methods=["POST"]),
    Route("/api/requests/login/validate", validate_login, methods=["POST"]),
]

app = Starlette(debug=False, routes=routes)


if __name__ == "__main__":
    uvicorn.run(app, host="127.0.0.1", port=8001)
