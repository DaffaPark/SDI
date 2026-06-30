package layanan

import (
    "time"
    "github.com/golang-jwt/jwt/v5"
)

type Claims struct {
    IDPegawai uint `json:"id_pegawai"`
    Level     uint `json:"id_level"`
    jwt.RegisteredClaims
}

func GenerateToken(jwtSecret []byte, idPegawai uint, level uint) (string, error) {
    claims := Claims{
        IDPegawai: idPegawai,
        Level:     level,
        RegisteredClaims: jwt.RegisteredClaims{
            ExpiresAt: jwt.NewNumericDate(time.Now().Add(24 * time.Hour)),
            IssuedAt:  jwt.NewNumericDate(time.Now()),
        },
    }
    token := jwt.NewWithClaims(jwt.SigningMethodHS256, claims)
    return token.SignedString(jwtSecret)
}