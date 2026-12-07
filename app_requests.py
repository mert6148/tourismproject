import re
from typing import Self

from pydantic import BaseModel, ConfigDict, Field, SecretStr, field_validator, model_validator


EMAIL_PATTERN = re.compile(r"^[^@\s]+@[^@\s]+\.[^@\s]+$")
USERNAME_PATTERN = r"^[A-Za-z0-9_.-]+$"


class RequestModel(BaseModel):
    model_config = ConfigDict(extra="forbid")

    @field_validator("email", "username", mode="before", check_fields=False)
    @classmethod
    def trim_identity_fields(cls, value: object) -> object:
        return value.strip() if isinstance(value, str) else value


class RegisterRequest(RequestModel):
    email: str = Field(min_length=3, max_length=254)
    username: str = Field(min_length=6, max_length=64, pattern=USERNAME_PATTERN)
    password: SecretStr = Field(min_length=12, max_length=128)
    password_confirmation: SecretStr

    @field_validator("email")
    @classmethod
    def validate_email(cls, value: str) -> str:
        if not EMAIL_PATTERN.fullmatch(value):
            raise ValueError("Enter a valid email address.")
        return value.lower()

    @model_validator(mode="after")
    def passwords_match(self) -> Self:
        if self.password.get_secret_value() != self.password_confirmation.get_secret_value():
            raise ValueError("Password confirmation does not match.")
        return self


class LoginRequest(RequestModel):
    email: str = Field(min_length=3, max_length=254)
    username: str = Field(min_length=6, max_length=64, pattern=USERNAME_PATTERN)
    password: SecretStr = Field(min_length=1, max_length=128)

    @field_validator("email")
    @classmethod
    def validate_email(cls, value: str) -> str:
        if not EMAIL_PATTERN.fullmatch(value):
            raise ValueError("Enter a valid email address.")
        return value.lower()
